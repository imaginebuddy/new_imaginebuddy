<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\SkillHeroCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Exception;

class AdminSkillsHeroController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function checkAdminAccess()
    {
        if (auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('skills') || auth()->user()->hasPermission('full_access')) {
            return;
        }
        abort(403, 'Unauthorized access to Hero Showcase management.');
    }

    /**
     * Display the 9-Card Hero Showcase management interface
     */
    public function index()
    {
        $this->checkAdminAccess();

        // Ensure all 9 positions exist
        $existingCards = SkillHeroCard::orderBy('position', 'asc')->get()->keyBy('position');
        $defaultDeck = SkillHeroCard::getDefaultDeck();

        $cards = [];
        for ($pos = 1; $pos <= 9; $pos++) {
            if (isset($existingCards[$pos])) {
                $cards[$pos] = $existingCards[$pos];
            } else {
                $def = $defaultDeck[$pos] ?? [
                    'position' => $pos,
                    'title' => 'Showcase Position #' . $pos,
                    'image_path' => '',
                    'alt_text' => 'Showcase Position #' . $pos,
                    'sort_order' => $pos,
                ];

                $created = SkillHeroCard::create([
                    'position' => $pos,
                    'title' => $def['title'],
                    'image_path' => $def['image_path'],
                    'alt_text' => $def['alt_text'] ?? null,
                    'sort_order' => $pos,
                    'is_active' => true,
                ]);
                $cards[$pos] = $created;
            }
        }

        $skills = Skill::published()->orderBy('title', 'asc')->get(['id', 'title', 'slug', 'cover_image']);

        return view('admin.skills.hero', compact('cards', 'skills'));
    }

    /**
     * Update the 9 Hero Showcase Cards
     */
    public function update(Request $request)
    {
        $this->checkAdminAccess();

        $request->validate([
            'hero_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:15360',
            'bulk_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:15360',
            'hero_titles.*' => 'nullable|string|max:255',
            'hero_alt_texts.*' => 'nullable|string|max:255',
            'hero_custom_urls.*' => 'nullable|string|max:500',
            'hero_skill_ids.*' => 'nullable|integer',
            'hero_sort_orders.*' => 'nullable|integer',
        ]);

        $heroDir = public_path('uploads/skills/hero');
        if (!File::exists($heroDir)) {
            File::makeDirectory($heroDir, 0755, true);
        }

        // Handle Bulk Upload if provided (assigns sequentially to positions 1 through 9)
        if ($request->hasFile('bulk_images')) {
            $bulkFiles = $request->file('bulk_images');
            foreach ($bulkFiles as $idx => $bFile) {
                $pos = $idx + 1;
                if ($pos > 9) break;

                $card = SkillHeroCard::firstOrNew(['position' => $pos]);
                $fileName = 'hero-card-pos-' . $pos . '-' . time() . '-' . uniqid() . '.' . $bFile->getClientOriginalExtension();
                $bFile->move($heroDir, $fileName);
                $relPath = 'uploads/skills/hero/' . $fileName;

                $size = @getimagesize($heroDir . '/' . $fileName);
                $width = $size ? $size[0] : null;
                $height = $size ? $size[1] : null;
                $aspectRatio = ($width && $height) ? round($width / $height, 2) : null;

                $card->image_path = $relPath;
                $card->width = $width;
                $card->height = $height;
                $card->aspect_ratio = $aspectRatio;
                $card->sort_order = $pos;
                $card->is_active = true;
                $card->save();
            }
        }

        // Process individual slot updates
        $titles = $request->input('hero_titles', []);
        $altTexts = $request->input('hero_alt_texts', []);
        $customUrls = $request->input('hero_custom_urls', []);
        $skillIds = $request->input('hero_skill_ids', []);
        $sortOrders = $request->input('hero_sort_orders', []);
        $activeFlags = $request->input('hero_is_active', []);

        for ($pos = 1; $pos <= 9; $pos++) {
            $card = SkillHeroCard::firstOrNew(['position' => $pos]);

            // Check if individual image upload was submitted for this position
            if ($request->hasFile("hero_images.{$pos}")) {
                $file = $request->file("hero_images.{$pos}");
                if ($file->isValid()) {
                    // Remove old image if stored in hero upload directory
                    if (!empty($card->image_path) && str_contains($card->image_path, 'uploads/skills/hero/')) {
                        $oldPath = public_path($card->image_path);
                        if (File::exists($oldPath)) {
                            @File::delete($oldPath);
                        }
                    }

                    $fileName = 'hero-card-pos-' . $pos . '-' . time() . '.' . $file->getClientOriginalExtension();
                    $file->move($heroDir, $fileName);
                    $relPath = 'uploads/skills/hero/' . $fileName;

                    $size = @getimagesize($heroDir . '/' . $fileName);
                    $card->image_path = $relPath;
                    $card->width = $size ? $size[0] : null;
                    $card->height = $size ? $size[1] : null;
                    $card->aspect_ratio = ($card->width && $card->height) ? round($card->width / $card->height, 2) : null;
                }
            }

            if (isset($titles[$pos])) {
                $card->title = $titles[$pos];
            }
            if (isset($altTexts[$pos])) {
                $card->alt_text = $altTexts[$pos];
            }
            if (isset($customUrls[$pos])) {
                $card->custom_url = $customUrls[$pos];
            }
            if (isset($skillIds[$pos])) {
                $card->skill_id = !empty($skillIds[$pos]) ? (int)$skillIds[$pos] : null;
            }
            if (isset($sortOrders[$pos])) {
                $card->sort_order = (int)$sortOrders[$pos];
            } else {
                $card->sort_order = $pos;
            }

            $card->is_active = isset($activeFlags[$pos]) ? (bool)$activeFlags[$pos] : true;
            $card->save();
        }

        return redirect()->route('admin.skills.hero.index')->withSuccess('Hero 9-Card Showcase updated successfully.');
    }

    /**
     * Clear / Reset a specific position card
     */
    public function destroy($id)
    {
        $this->checkAdminAccess();
        $card = SkillHeroCard::findOrFail($id);

        if (!empty($card->image_path) && str_contains($card->image_path, 'uploads/skills/hero/')) {
            $fPath = public_path($card->image_path);
            if (File::exists($fPath)) {
                @File::delete($fPath);
            }
        }

        // Reset to default deck item
        $defaults = SkillHeroCard::getDefaultDeck();
        $def = $defaults[$card->position] ?? null;

        if ($def) {
            $card->update([
                'title' => $def['title'],
                'image_path' => $def['image_path'],
                'alt_text' => $def['alt_text'],
                'custom_url' => null,
                'skill_id' => null,
                'sort_order' => $card->position,
                'is_active' => true,
            ]);
        } else {
            $card->update([
                'image_path' => '',
                'title' => 'Position #' . $card->position,
            ]);
        }

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Position reset to default.']);
        }

        return back()->withSuccess('Position #' . $card->position . ' reset successfully.');
    }

    /**
     * Restore all 9 default reference cards
     */
    public function seedDefaults()
    {
        $this->checkAdminAccess();
        $defaultDeck = SkillHeroCard::getDefaultDeck();

        foreach ($defaultDeck as $pos => $data) {
            $fullPath = public_path(ltrim(str_replace('public/', '', $data['image_path']), '/'));
            $width = null;
            $height = null;
            $aspectRatio = null;

            if (File::exists($fullPath)) {
                $size = @getimagesize($fullPath);
                if ($size && $size[1] > 0) {
                    $width = $size[0];
                    $height = $size[1];
                    $aspectRatio = round($width / $height, 2);
                }
            }

            SkillHeroCard::updateOrCreate(
                ['position' => $pos],
                [
                    'title' => $data['title'],
                    'image_path' => $data['image_path'],
                    'alt_text' => $data['alt_text'],
                    'width' => $width,
                    'height' => $height,
                    'aspect_ratio' => $aspectRatio,
                    'sort_order' => $data['sort_order'],
                    'is_active' => true,
                ]
            );
        }

        return redirect()->route('admin.skills.hero.index')->withSuccess('All 9 hero cards restored to default reference packshots.');
    }
}

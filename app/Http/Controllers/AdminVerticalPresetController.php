<?php

namespace App\Http\Controllers;

use App\Models\VerticalSectionPreset;
use App\Services\PageJsonService;
use App\Services\PresetLivePreviewService;
use App\Services\VerticalSectionPresetService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Purify;

class AdminVerticalPresetController extends Controller
{
    public function __construct(
        protected VerticalSectionPresetService $presetService,
        protected PageJsonService $jsonService
    ) {}

    /**
     * Check permission helper.
     */
    protected function checkPermission(): void
    {
        $user = auth()->user();
        if (!$user->hasPermission('page_manager') && !$user->hasPermission('seo_pages') && !$user->hasPermission('full_access')) {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Display all Vertical Section Presets.
     */
    public function index(Request $request)
    {
        $this->checkPermission();

        $query = VerticalSectionPreset::with('updater')->orderBy('route_prefix')->orderBy('id');

        if ($request->filled('vertical') && $request->vertical !== 'all') {
            $query->where('route_prefix', $request->vertical);
        }

        $presets = $query->get();
        $verticals = $this->presetService->getAllVerticals();

        return view('admin.page-manager.presets.index', compact('presets', 'verticals'));
    }

    /**
     * Show form to create a new Vertical Section Preset.
     */
    public function create(Request $request)
    {
        $this->checkPermission();

        $verticals = $this->presetService->getAllVerticals();
        $sectionLibrary = $this->presetService->getSectionLibrary();
        $groupedSectionLibrary = $this->presetService->getGroupedSectionLibrary();
        $defaultVertical = $request->query('vertical', 'use-case');
        if (!$this->presetService->isValidVertical($defaultVertical)) {
            $defaultVertical = 'use-case';
        }

        $preset = new VerticalSectionPreset([
            'route_prefix' => $defaultVertical,
            'is_active' => true,
            'version' => 1,
            'sections_config' => $this->presetService->getPresetSections($defaultVertical, 'solution'),
        ]);

        return view('admin.page-manager.presets.form', [
            'preset' => $preset,
            'verticals' => $verticals,
            'sectionLibrary' => $sectionLibrary,
            'groupedSectionLibrary' => $groupedSectionLibrary,
            'isEdit' => false,
        ]);
    }

    /**
     * Store a newly created preset.
     */
    public function store(Request $request)
    {
        $this->checkPermission();

        $validated = $this->validatePresetRequest($request);
        $sections = $this->parseAndValidateSections($request->input('sections_json', '[]'));

        $identifier = !empty($validated['identifier'])
            ? Str::slug($validated['identifier'])
            : Str::slug($validated['name']);

        $baseId = $identifier;
        $counter = 1;
        while (VerticalSectionPreset::where('identifier', $identifier)->exists()) {
            $identifier = $baseId . '-' . $counter++;
        }

        $preset = VerticalSectionPreset::create([
            'name' => $validated['name'],
            'identifier' => $identifier,
            'route_prefix' => $validated['route_prefix'],
            'description' => $validated['description'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'sections_config' => $sections,
            'version' => 1,
            'updated_by' => auth()->id(),
        ]);

        return redirect('panel/admin/page-manager/presets/edit/' . $preset->id)
            ->with('success_message', 'Vertical Section Preset created successfully.');
    }

    /**
     * Show form to edit an existing preset.
     */
    public function edit($id)
    {
        $this->checkPermission();

        $preset = VerticalSectionPreset::findOrFail($id);
        $verticals = $this->presetService->getAllVerticals();
        $sectionLibrary = $this->presetService->getSectionLibrary();
        $groupedSectionLibrary = $this->presetService->getGroupedSectionLibrary();

        return view('admin.page-manager.presets.form', [
            'preset' => $preset,
            'verticals' => $verticals,
            'sectionLibrary' => $sectionLibrary,
            'groupedSectionLibrary' => $groupedSectionLibrary,
            'isEdit' => true,
        ]);
    }

    /**
     * Render a live frontend preview of the current preset configuration (never saves to DB).
     */
    public function livePreview(Request $request, PresetLivePreviewService $previewService)
    {
        $this->checkPermission();

        $sections = [];
        if ($request->filled('sections_json')) {
            $decoded = json_decode((string) $request->input('sections_json'), true);
            if (is_array($decoded)) {
                $sections = $decoded;
            }
        } elseif (is_array($request->input('sections'))) {
            $sections = $request->input('sections');
        }

        $viewData = $previewService->buildPreviewPayload([
            'name' => $request->input('name', 'Preset Live Preview'),
            'route_prefix' => $request->input('route_prefix', 'use-case'),
            'sections' => $sections,
        ]);

        return view('cms.detail', $viewData);
    }

    /**
     * Update an existing preset (preserving previous version snapshot, never touching existing pages).
     */
    public function update(Request $request, $id)
    {
        $this->checkPermission();

        $preset = VerticalSectionPreset::findOrFail($id);
        $validated = $this->validatePresetRequest($request, $preset->id);
        $sections = $this->parseAndValidateSections($request->input('sections_json', '[]'));

        // Snapshot previous configuration before updating
        $preset->previous_config = [
            'name' => $preset->name,
            'identifier' => $preset->identifier,
            'route_prefix' => $preset->route_prefix,
            'description' => $preset->description,
            'notes' => $preset->notes,
            'is_active' => $preset->is_active,
            'sections_config' => $preset->sections_config,
            'version' => $preset->version,
        ];

        $preset->name = $validated['name'];
        $preset->identifier = Str::slug($validated['identifier'] ?: $preset->identifier);
        $preset->route_prefix = $validated['route_prefix'];
        $preset->description = $validated['description'] ?? null;
        $preset->notes = $validated['notes'] ?? null;
        $preset->is_active = $request->boolean('is_active');
        $preset->sections_config = $sections;
        $preset->version = $preset->version + 1;
        $preset->updated_by = auth()->id();
        $preset->save();

        return redirect('panel/admin/page-manager/presets/edit/' . $preset->id)
            ->with('success_message', "Preset updated to v{$preset->version}. Existing published pages were not modified.");
    }

    /**
     * Duplicate an existing preset (created inactive for safe customization).
     */
    public function duplicate($id)
    {
        $this->checkPermission();

        $source = VerticalSectionPreset::findOrFail($id);
        $baseId = $source->identifier . '-copy';
        $identifier = $baseId;
        $counter = 1;
        while (VerticalSectionPreset::where('identifier', $identifier)->exists()) {
            $identifier = $baseId . '-' . $counter++;
        }

        $copy = VerticalSectionPreset::create([
            'name' => $source->name . ' (Copy)',
            'identifier' => $identifier,
            'route_prefix' => $source->route_prefix,
            'description' => $source->description,
            'notes' => $source->notes,
            'is_active' => false,
            'sections_config' => $source->sections_config,
            'version' => 1,
            'updated_by' => auth()->id(),
        ]);

        return redirect('panel/admin/page-manager/presets/edit/' . $copy->id)
            ->with('success_message', 'Preset duplicated in Inactive state. Customize and enable it when ready.');
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus($id)
    {
        $this->checkPermission();

        $preset = VerticalSectionPreset::findOrFail($id);
        $preset->is_active = !$preset->is_active;
        $preset->updated_by = auth()->id();
        $preset->save();

        $state = $preset->is_active ? 'enabled' : 'disabled';

        return redirect()->back()
            ->with('success_message', "Preset '{$preset->name}' has been {$state}.");
    }

    /**
     * Restore the previous saved preset configuration.
     */
    public function restorePrevious($id)
    {
        $this->checkPermission();

        $preset = VerticalSectionPreset::findOrFail($id);
        $prev = $preset->previous_config;

        if (empty($prev) || !is_array($prev)) {
            return redirect()->back()->withErrors(['preset' => 'No previous version is available to restore.']);
        }

        $currentSnapshot = [
            'name' => $preset->name,
            'identifier' => $preset->identifier,
            'route_prefix' => $preset->route_prefix,
            'description' => $preset->description,
            'notes' => $preset->notes,
            'is_active' => $preset->is_active,
            'sections_config' => $preset->sections_config,
            'version' => $preset->version,
        ];

        $preset->name = $prev['name'] ?? $preset->name;
        $preset->route_prefix = $prev['route_prefix'] ?? $preset->route_prefix;
        $preset->description = $prev['description'] ?? $preset->description;
        $preset->notes = $prev['notes'] ?? $preset->notes;
        $preset->is_active = array_key_exists('is_active', $prev) ? (bool) $prev['is_active'] : $preset->is_active;
        $preset->sections_config = $prev['sections_config'] ?? $preset->sections_config;
        $preset->previous_config = $currentSnapshot;
        $preset->version = $preset->version + 1;
        $preset->updated_by = auth()->id();
        $preset->save();

        return redirect('panel/admin/page-manager/presets/edit/' . $preset->id)
            ->with('success_message', "Restored previous configuration as v{$preset->version}.");
    }

    /**
     * Safely delete a preset (prevents deleting the sole/active preset for a vertical).
     */
    public function destroy($id)
    {
        $this->checkPermission();

        $preset = VerticalSectionPreset::findOrFail($id);

        if ($preset->is_active) {
            return redirect()->back()->withErrors([
                'preset' => 'Active presets cannot be deleted directly. Disable the preset first to prevent accidental disruption.',
            ]);
        }

        $remainingForVertical = VerticalSectionPreset::where('route_prefix', $preset->route_prefix)
            ->where('id', '!=', $preset->id)
            ->count();

        if ($remainingForVertical === 0) {
            return redirect()->back()->withErrors([
                'preset' => "Cannot delete the only preset associated with '{$preset->route_prefix}'.",
            ]);
        }

        $preset->delete();

        return redirect('panel/admin/page-manager/presets')
            ->with('success_message', 'Preset deleted successfully.');
    }

    /**
     * Export a preset as JSON.
     */
    public function exportJson(Request $request, $id)
    {
        $this->checkPermission();

        $preset = VerticalSectionPreset::findOrFail($id);
        $payload = $this->jsonService->exportPreset($preset);

        if ($request->boolean('raw')) {
            return response()->json($payload, 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }

        $filename = 'preset-' . $preset->identifier . '-v' . $preset->version . '.json';

        return response(
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            200,
            [
                'Content-Type' => 'application/json',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }

    /**
     * Import a preset from JSON.
     */
    public function importJson(Request $request)
    {
        $this->checkPermission();

        $request->validate([
            'json_content' => 'required|string',
        ]);

        try {
            $preset = $this->jsonService->importPreset($request->input('json_content'), auth()->id());

            return response()->json([
                'success' => true,
                'message' => "Preset '{$preset->name}' imported successfully (v{$preset->version}).",
                'redirect_url' => url('panel/admin/page-manager/presets/edit/' . $preset->id),
                'preset' => $preset,
            ]);
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Validation failed.';
            return response()->json([
                'success' => false,
                'message' => $firstError,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to import preset JSON: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Validate core preset request fields.
     */
    protected function validatePresetRequest(Request $request, ?int $ignoreId = null): array
    {
        $verticalKeys = implode(',', $this->presetService->getVerticalKeys());
        $uniqueRule = 'nullable|string|max:100|unique:vertical_section_presets,identifier' . ($ignoreId ? ',' . $ignoreId : '');

        return $request->validate([
            'name' => 'required|string|max:150',
            'identifier' => $uniqueRule,
            'route_prefix' => 'required|string|in:' . $verticalKeys,
            'description' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:2000',
            'sections_json' => 'required|string',
        ]);
    }

    /**
     * Parse and validate the sections JSON submitted by the Preset Editor.
     */
    protected function parseAndValidateSections(string $rawJson): array
    {
        $decoded = json_decode($rawJson, true);
        if (!is_array($decoded)) {
            throw ValidationException::withMessages([
                'sections_json' => ['Sections configuration must be valid JSON.'],
            ]);
        }

        $supported = implode(', ', $this->presetService->getSupportedSectionTypes());
        $cleaned = [];

        foreach ($decoded as $idx => $sec) {
            if (!is_array($sec) || empty($sec['type'])) {
                throw ValidationException::withMessages([
                    'sections_json' => ["Section at position " . ($idx + 1) . " is missing a valid 'type'."],
                ]);
            }

            if (!$this->presetService->isSupportedSectionType($sec['type'])) {
                throw ValidationException::withMessages([
                    'sections_json' => ["Unsupported section type '{$sec['type']}'. Allowed types: {$supported}."],
                ]);
            }

            $type = $this->presetService->normalizeSectionType($sec['type']);
            $settings = is_array($sec['settings'] ?? null) ? $sec['settings'] : [];

            $cleaned[] = [
                'type' => $type,
                'badge' => $sec['badge'] ?? null,
                'heading' => $sec['heading'] ?? null,
                'subheading' => $sec['subheading'] ?? null,
                'content' => !empty($sec['content']) ? Purify::clean($sec['content']) : null,
                'settings' => $settings,
                'is_active' => array_key_exists('is_active', $sec) ? (bool) $sec['is_active'] : true,
            ];
        }

        return $cleaned;
    }
}

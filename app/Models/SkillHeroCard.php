<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillHeroCard extends Model
{
    use HasFactory;

    protected $table = 'skill_hero_cards';

    protected $fillable = [
        'position',
        'title',
        'image_path',
        'alt_text',
        'skill_id',
        'custom_url',
        'width',
        'height',
        'aspect_ratio',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'position' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'width' => 'integer',
        'height' => 'integer',
    ];

    public function skill()
    {
        return $this->belongsTo(Skill::class, 'skill_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Absolute URL to the hero image
     */
    public function getUrlAttribute(): string
    {
        if (empty($this->image_path)) {
            return '';
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        $clean = ltrim($this->image_path, '/');
        if (str_starts_with($clean, 'public/')) {
            return url($clean);
        }

        return url('public/' . $clean);
    }

    /**
     * Fallback title if empty
     */
    public function getEffectiveTitleAttribute(): string
    {
        if (!empty($this->title)) {
            return $this->title;
        }

        if ($this->skill) {
            return $this->skill->title;
        }

        return 'Commercial Concept #' . $this->position;
    }

    /**
     * Default 9 cards matching the reference aesthetic
     */
    public static function getDefaultDeck(): array
    {
        return [
            1 => [
                'position' => 1,
                'title' => 'Bridal Kundan Chandelier Earrings',
                'image_path' => 'public/uploads/preview/bridal-kundan-chandelier-earrings-on-model-lifestyle-prompt-11793629573zfgomjgeuo.jpg',
                'alt_text' => 'Luxury Bridal Kundan Earrings Commercial Packshot',
                'sort_order' => 1,
            ],
            2 => [
                'position' => 2,
                'title' => 'Crispy Food & Sauce Drip Studio',
                'image_path' => 'public/uploads/preview/crispy-fried-chicken-dripping-hot-sauce-into-jar-11788015103xqoohzo7qx.jpeg',
                'alt_text' => 'Crispy Food Commercial Packshot with Sauce Drip',
                'sort_order' => 2,
            ],
            3 => [
                'position' => 3,
                'title' => 'Beverage Can Splash on Court',
                'image_path' => 'public/uploads/preview/beverage-can-close-up-with-model-on-tennis-court-11788002284fme7txpqn6.jpeg',
                'alt_text' => 'Chilled Beverage Can Lifestyle Commercial Shot',
                'sort_order' => 3,
            ],
            4 => [
                'position' => 4,
                'title' => 'Beauty Model Cleanser Swatch',
                'image_path' => 'public/uploads/preview/beauty-model-holding-cleanser-with-gel-swatch-11787919776igzb3wvkvc.jpeg',
                'alt_text' => 'Luxury Skincare Gel Swatch Commercial Lookbook',
                'sort_order' => 4,
            ],
            5 => [
                'position' => 5,
                'title' => 'Festive Commercial Packshot Studio',
                'image_path' => 'public/uploads/skills/covers/festive-commercial-packshot.jpg',
                'alt_text' => 'Festive Heritage Jewelry Studio Packshot with Brass Lamps',
                'sort_order' => 5,
            ],
            6 => [
                'position' => 6,
                'title' => 'Athlete Protein Fitness Hero',
                'image_path' => 'public/uploads/preview/athlete-protein-powder-hero-portrait-with-fitness-model-117879872614khv8xs8vy.jpeg',
                'alt_text' => 'Fitness Supplement Commercial Campaign Hero',
                'sort_order' => 6,
            ],
            7 => [
                'position' => 7,
                'title' => 'Urban Beverage Pouch Rooftop',
                'image_path' => 'public/uploads/preview/drink-pouch-in-hand-on-urban-rooftop-lifestyle-shot-117895614039u25e1n5bx.jpeg',
                'alt_text' => 'Drink Pouch in Hand Rooftop Lifestyle Concept',
                'sort_order' => 7,
            ],
            8 => [
                'position' => 8,
                'title' => 'Conditioner Caustics Water Pool',
                'image_path' => 'public/uploads/preview/conditioner-bottle-on-pool-float-with-water-caustics-11790755762ncsxn97ubh.jpeg',
                'alt_text' => 'Luxury Cosmetic Bottle on Water Caustics Pool Float',
                'sort_order' => 8,
            ],
            9 => [
                'position' => 9,
                'title' => 'Floating Beverage Can Splash',
                'image_path' => 'public/uploads/preview/beverage-cans-floating-shot-with-squeezed-berry-dripping-11788002282gwrmgomf9c.jpeg',
                'alt_text' => 'Dynamic Floating Beverage Cans with Squeezed Berry Drops',
                'sort_order' => 9,
            ],
        ];
    }
}

<?php

namespace App\Http\Requests\UniversalPages;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUniversalPageRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'page_title'   => 'required|string|max:255',
            'url_keyword'  => 'nullable|string|alpha_dash|max:100',
            'page_type'    => 'required|in:program,pathway,landing,unit,service',
            'status'       => 'nullable|boolean',
            'seo_title'    => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'featured_image'  => 'sometimes|sometimes|nullable|file|max:2048',

            'hero_bg_color'          => 'nullable|string|max:20',
            'bullets_bg_color'       => 'nullable|string|max:20',
            'editor1_bg_color'       => 'nullable|string|max:20',
            'cards1_bg_color'        => 'nullable|string|max:20',
            'process_bg_color'       => 'nullable|string|max:20',
            'cards2_bg_color'        => 'nullable|string|max:20',
            'editor2_bg_color'       => 'nullable|string|max:20',
            'cta1_bg_color'          => 'nullable|string|max:20',
            'faq_bg_color'           => 'nullable|string|max:20',
            'cta2_bg_color'          => 'nullable|string|max:20',
            'quick_facts_bg_color'   => 'nullable|string|max:20',
            'link_boxes_bg_color'    => 'nullable|string|max:20',

            'hero_enabled'           => 'nullable|boolean',
            'hero_eyebrow'           => 'nullable|string|max:200',
            'hero_title'             => 'nullable|string|max:255',
            'hero_subtitle'          => 'nullable|string|max:255',
            'hero_description'       => 'nullable|string',
            'hero_image'             => 'sometimes|sometimes|nullable|file|max:2048',
            'hero_primary_cta_text'  => 'nullable|string|max:100',
            'hero_primary_cta_link'  => 'nullable|string|max:500',
            'hero_secondary_cta_text'=> 'nullable|string|max:100',
            'hero_secondary_cta_link'=> 'nullable|string|max:500',

            'bullets_enabled'  => 'nullable|boolean',
            'bullets_title'    => 'nullable|string|max:255',
            'bullets_intro'    => 'nullable|string',
            'bullets_image'    => 'sometimes|sometimes|nullable|file|max:2048',
            'bullets_items'    => 'nullable|array',
            'bullets_items.*.text' => 'nullable|string',
            'bullets_items.*.icon' => 'nullable|string|max:100',

            'editor1_enabled'  => 'nullable|boolean',
            'editor1_title'    => 'nullable|string|max:255',
            'editor1_content'  => 'nullable|string',

            'cards1_enabled'   => 'nullable|boolean',
            'cards1_title'     => 'nullable|string|max:255',
            'cards1_intro'     => 'nullable|string',
            'cards1_items'     => 'nullable|array',
            'cards1_items.*.title'       => 'nullable|string|max:255',
            'cards1_items.*.description' => 'nullable|string',
            'cards1_items.*.icon'        => 'nullable|string|max:100',
            'cards1_items.*.link_text'   => 'nullable|string|max:100',
            'cards1_items.*.link_url'    => 'nullable|string|max:500',

            'process_enabled'  => 'nullable|boolean',
            'process_title'    => 'nullable|string|max:255',
            'process_intro'    => 'nullable|string',
            'process_items'    => 'nullable|array',
            'process_items.*.step_number'      => 'nullable|string|max:10',
            'process_items.*.step_title'       => 'nullable|string|max:255',
            'process_items.*.step_description' => 'nullable|string',

            'cards2_enabled'   => 'nullable|boolean',
            'cards2_title'     => 'nullable|string|max:255',
            'cards2_intro'     => 'nullable|string',
            'cards2_items'     => 'nullable|array',
            'cards2_items.*.title'       => 'nullable|string|max:255',
            'cards2_items.*.label'       => 'nullable|string|max:100',
            'cards2_items.*.description' => 'nullable|string',
            'cards2_items.*.image_file'  => 'sometimes|sometimes|nullable|file|max:2048',
            'cards2_items.*.link_text'   => 'nullable|string|max:100',
            'cards2_items.*.link_url'    => 'nullable|string|max:500',

            'editor2_enabled'  => 'nullable|boolean',
            'editor2_title'    => 'nullable|string|max:255',
            'editor2_content'  => 'nullable|string',

            'cta1_enabled'         => 'nullable|boolean',
            'cta1_title'           => 'nullable|string|max:255',
            'cta1_description'     => 'nullable|string',
            'cta1_primary_text'    => 'nullable|string|max:100',
            'cta1_primary_link'    => 'nullable|string|max:500',
            'cta1_secondary_text'  => 'nullable|string|max:100',
            'cta1_secondary_link'  => 'nullable|string|max:500',

            'faq_enabled'      => 'nullable|boolean',
            'faq_title'        => 'nullable|string|max:255',
            'faq_intro'        => 'nullable|string',
            'faq_items'        => 'nullable|array',
            'faq_items.*.question' => 'nullable|string|max:500',
            'faq_items.*.answer'   => 'nullable|string',

            'cta2_enabled'         => 'nullable|boolean',
            'cta2_title'           => 'nullable|string|max:255',
            'cta2_description'     => 'nullable|string',
            'cta2_primary_text'    => 'nullable|string|max:100',
            'cta2_primary_link'    => 'nullable|string|max:500',
            'cta2_secondary_text'  => 'nullable|string|max:100',
            'cta2_secondary_link'  => 'nullable|string|max:500',

            'quick_facts_enabled'                   => 'nullable|boolean',
            'quick_facts_title'                     => 'nullable|string|max:255',
            'quick_facts_description'               => 'nullable|string',
            'quick_facts_btn1_text'                 => 'nullable|string|max:100',
            'quick_facts_btn1_link'                 => 'nullable|string|max:500',
            'quick_facts_btn2_text'                 => 'nullable|string|max:100',
            'quick_facts_btn2_link'                 => 'nullable|string|max:500',
            'quick_facts_items'                     => 'nullable|array',
            'quick_facts_items.*.fact_title'        => 'nullable|string|max:255',
            'quick_facts_items.*.fact_description'  => 'nullable|string',

            'link_boxes_enabled'                        => 'nullable|boolean',
            'link_boxes_title'                          => 'nullable|string|max:255',
            'link_boxes_description'                    => 'nullable|string',
            'link_boxes_items'                          => 'nullable|array',
            'link_boxes_items.*.box_title'              => 'nullable|string|max:255',
            'link_boxes_items.*.links'                  => 'nullable|array',
            'link_boxes_items.*.links.*.link_text'      => 'nullable|string|max:255',
            'link_boxes_items.*.links.*.link_url'       => 'nullable|string|max:500',
        ];
    }
}
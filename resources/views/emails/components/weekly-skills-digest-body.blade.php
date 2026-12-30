<div style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; max-width: 600px; margin: 0 auto;">

    <!-- Digest Header -->
    <div style="text-align: left; margin-bottom: 24px;">
        <span style="display: inline-block; background-color: #ecfdf5; color: #047857; font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 4px 12px; border-radius: 20px; letter-spacing: 0.8px; margin-bottom: 12px;">
            Weekly Skills Drop &bull; {{ $periodLabel }}
        </span>
        <h1 style="margin: 0 0 10px 0; font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.3;">
            {{ $headline ?? 'New AI Skills Added This Week' }}
        </h1>
        <p style="margin: 0; font-size: 15px; line-height: 1.6; color: #475569;">
            Hi {name}, here are the newest commercial AI Skills published on Imagine Buddy last week. Download and plug them straight into your workflow to generate studio-grade results faster.
        </p>
    </div>

    <!-- Skills List -->
    @if(!empty($skills) && $skills->isNotEmpty())
        <div style="margin-bottom: 28px;">
            @foreach($skills as $skill)
                @php
                    $skillUrl = route('skills.show', $skill->slug);
                    $shortDesc = !empty($skill->short_description)
                        ? $skill->short_description
                        : (!empty($skill->description) ? $skill->description : '');
                @endphp
                <table width="100%" cellpadding="0" cellspacing="0" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 24px; overflow: hidden; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
                    <!-- Cover / Thumbnail Image -->
                    <tr>
                        <td style="padding: 0; background-color: #f8fafc; text-align: center;">
                            <a href="{{ $skillUrl }}" target="_blank" style="display: block; text-decoration: none;">
                                <img src="{{ $skill->cover_image_url }}" alt="{{ $skill->title }}" style="width: 100%; height: auto; max-width: 600px; display: block; margin: 0 auto; border-top-left-radius: 12px; border-top-right-radius: 12px;" />
                            </a>
                        </td>
                    </tr>

                    <!-- Skill Details -->
                    <tr>
                        <td style="padding: 22px;">
                            <div style="margin-bottom: 8px;">
                                <span style="display: inline-block; background-color: #f1f5f9; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 3px 10px; border-radius: 6px; letter-spacing: 0.5px;">
                                    {{ $skill->categoryRel->name ?? ucfirst($skill->category ?? 'AI Skill') }}
                                </span>
                                @if(!empty($skill->ai_platform))
                                    <span style="display: inline-block; background-color: #eef2ff; color: #4338ca; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 6px; margin-left: 6px;">
                                        {{ $skill->ai_platform }}
                                    </span>
                                @endif
                            </div>

                            <h2 style="margin: 0 0 10px 0; font-size: 19px; font-weight: 700; line-height: 1.4; color: #0f172a;">
                                <a href="{{ $skillUrl }}" target="_blank" style="color: #0f172a; text-decoration: none;">
                                    {{ $skill->title }}
                                </a>
                            </h2>

                            @if(!empty($shortDesc))
                                <p style="margin: 0 0 16px 0; font-size: 14px; line-height: 1.5; color: #64748b;">
                                    {{ Str::limit(strip_tags($shortDesc), 160) }}
                                </p>
                            @endif

                            <div style="margin-top: 14px;">
                                <a href="{{ $skillUrl }}" target="_blank" style="display: inline-block; background-color: #0f172a; color: #ffffff !important; padding: 11px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none;">
                                    Explore Skill &rarr;
                                </a>
                            </div>
                        </td>
                    </tr>
                </table>
            @endforeach
        </div>
    @endif

    <!-- Catalog Footer Banner -->
    <div style="text-align: center; margin: 32px 0 12px 0; padding: 24px; background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1;">
        <h3 style="margin: 0 0 8px 0; font-size: 17px; font-weight: 700; color: #0f172a;">
            Explore the Full AI Skills Library
        </h3>
        <p style="margin: 0 0 18px 0; font-size: 13px; line-height: 1.5; color: #64748b; max-width: 440px; margin-left: auto; margin-right: auto;">
            Discover ready-to-use commercial AI Skills built for ChatGPT, Gemini, and studio product workflows.
        </p>
        <a href="{{ route('skills.index') }}" target="_blank" style="display: inline-block; background: linear-gradient(135deg, #059669 0%, #0d9488 100%); color: #ffffff !important; padding: 12px 30px; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);">
            Browse All AI Skills &rarr;
        </a>
    </div>

</div>

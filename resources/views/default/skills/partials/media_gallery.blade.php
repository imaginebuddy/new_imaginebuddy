@php
    $gallery = $skill->gallery_items;
    $count = $gallery->count();
    $mode = $mode ?? 'card';
    $galleryId = 'skill-gallery-' . $skill->id . '-' . $mode . '-' . uniqid();
@endphp

@if ($mode === 'card')
    @php
        // Detect initial aspect ratio for the card media box
        $firstItem = $gallery->first();
        $cardW = $firstItem->width ?? null;
        $cardH = $firstItem->height ?? null;
        $initialAspectCss = '';
        $initialAspectVal = null;
        $initialOrientation = 'square';

        if ($firstItem) {
            $firstIsVid = !empty($firstItem->is_video) || ($firstItem->media_type ?? '') === 'video';
            if ($firstIsVid) {
                $initialAspectCss = '16 / 9';
                $initialAspectVal = 16 / 9;
                $initialOrientation = 'landscape';
            } elseif (!empty($cardW) && !empty($cardH) && $cardW > 0 && $cardH > 0) {
                $initialAspectVal = (float)$cardW / (float)$cardH;
                $initialAspectCss = $cardW . ' / ' . $cardH;
            } elseif (!empty($firstItem->aspect_ratio)) {
                if (str_contains($firstItem->aspect_ratio, ':')) {
                    $parts = explode(':', $firstItem->aspect_ratio);
                    if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1]) && (float)$parts[1] > 0) {
                        $initialAspectVal = (float)$parts[0] / (float)$parts[1];
                        $initialAspectCss = $parts[0] . ' / ' . $parts[1];
                    }
                } elseif (is_numeric($firstItem->aspect_ratio) && (float)$firstItem->aspect_ratio > 0) {
                    $initialAspectVal = (float)$firstItem->aspect_ratio;
                    $initialAspectCss = ($initialAspectVal >= 0.92 && $initialAspectVal <= 1.08) ? '1 / 1' : $initialAspectVal;
                }
            }

            if (!$initialAspectVal && !empty($firstItem->file_path) && !str_starts_with($firstItem->file_path, 'http')) {
                $cleanRel = ltrim(str_replace('public/', '', $firstItem->file_path), '/');
                if (file_exists(public_path($cleanRel))) {
                    $sz = @getimagesize(public_path($cleanRel));
                    if ($sz && !empty($sz[0]) && !empty($sz[1])) {
                        $cardW = $sz[0];
                        $cardH = $sz[1];
                        $initialAspectVal = (float)$cardW / (float)$cardH;
                        $initialAspectCss = $cardW . ' / ' . $cardH;
                    }
                }
            }

            if ($initialAspectVal) {
                if ($initialAspectVal >= 0.92 && $initialAspectVal <= 1.08) {
                    $initialOrientation = 'square';
                } elseif ($initialAspectVal < 0.92) {
                    $initialOrientation = 'portrait';
                } else {
                    $initialOrientation = 'landscape';
                }
            }
        }
    @endphp
    <!-- ==========================================
         SKILL CARD MEDIA SLIDER (Mode: Card)
         ========================================== -->
    <div class="prompt-card-carousel skill-media-slider skill-card-media-box position-relative w-100 overflow-hidden {{ $initialOrientation ? 'aspect-' . $initialOrientation : '' }}" 
         id="{{ $galleryId }}"
         data-current-slide="0" 
         data-total-slides="{{ $count }}"
         style="{{ $initialAspectCss ? 'aspect-ratio: ' . $initialAspectCss . ';' : '' }} border-radius: 18px; background-color: #f8fafc;">

        <!-- Top Badges Overlay: Category on Left, Heart / Likes on Right -->
        <div class="position-absolute top-0 start-0 w-100 d-flex justify-content-between align-items-center" style="z-index: 15; pointer-events: none; padding: 14px 14px;">
            <div class="d-inline-flex align-items-center gap-1.5 flex-wrap" style="pointer-events: auto;">
                <!-- Category Pill Badge -->
                <span class="badge skill-badge-category">
                    {{ $skill->categoryRel->name ?? ($skill->category === 'video' ? 'Video & Motion' : 'Commercial Packshot') }}
                </span>
            </div>

            <!-- Top Right Heart / Favorite Counter Circle -->
            <div style="pointer-events: auto;">
                <div class="skill-card-fav-badge" data-skill-id="{{ $skill->id }}" title="Like this skill">
                    <i class="bi bi-download fav-icon"></i>
                    <span class="fav-count">{{ max(1, $skill->downloads_count) }}</span>
                </div>
            </div>
        </div>

        <!-- Quick View Overlay Button (Hover Reveal) -->
        <button type="button" 
                class="btn btn-sm btn-dark rounded-pill position-absolute top-50 start-50 translate-middle z-3 shadow-lg quick-view-btn skill-card-quickview-btn d-none d-md-inline-flex align-items-center" 
                data-skill-id="{{ $skill->id }}" 
                title="Quick View" 
                style="pointer-events: auto;">
            <i class="bi bi-eye"></i>
            <span>Quick View</span>
        </button>

        <!-- Slides Track -->
        <div class="prompt-carousel-track w-100 h-100 position-relative">
            @forelse ($gallery as $idx => $item)
                @php
                    $isVid = !empty($item->is_video) || ($item->media_type ?? '') === 'video';
                    if (!$isVid && !empty($item->file_path)) {
                        $rawExt = strtolower(pathinfo(parse_url($item->file_path, PHP_URL_PATH) ?: $item->file_path, PATHINFO_EXTENSION));
                        $isVid = in_array($rawExt, ['mp4', 'webm', 'mov', 'm4v', 'ogg']);
                    }
                    $src = $item->url ?? $item->file_path;
                    $thumb = !empty($item->thumbnail_url) ? $item->thumbnail_url : null;
                    
                    // Check if $thumb is a genuine image
                    $hasImageThumb = false;
                    if (!empty($thumb)) {
                        $thumbPathOnly = parse_url($thumb, PHP_URL_PATH) ?: $thumb;
                        $thumbExt = strtolower(pathinfo($thumbPathOnly, PATHINFO_EXTENSION));
                        $hasImageThumb = in_array($thumbExt, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'avif']);
                    }

                    // For video items, ONLY use poster if this item has its own valid image thumbnail
                    $posterImage = ($isVid && $hasImageThumb) ? $thumb : '';
                    $hasValidPoster = !empty($posterImage);

                    // Slide aspect ratio
                    $itemW = $item->width ?? null;
                    $itemH = $item->height ?? null;
                    $slideAspectVal = null;
                    $slideAspectCss = '';
                    $slideOrientation = 'square';

                    if ($isVid) {
                        $slideAspectVal = 16 / 9;
                        $slideAspectCss = '16 / 9';
                        $slideOrientation = 'landscape';
                    } elseif (!empty($itemW) && !empty($itemH) && $itemW > 0 && $itemH > 0) {
                        $slideAspectVal = (float)$itemW / (float)$itemH;
                        $slideAspectCss = $itemW . ' / ' . $itemH;
                    } elseif (!empty($item->aspect_ratio)) {
                        if (str_contains($item->aspect_ratio, ':')) {
                            $parts = explode(':', $item->aspect_ratio);
                            if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1]) && (float)$parts[1] > 0) {
                                $slideAspectVal = (float)$parts[0] / (float)$parts[1];
                                $slideAspectCss = $parts[0] . ' / ' . $parts[1];
                            }
                        } elseif (is_numeric($item->aspect_ratio) && (float)$item->aspect_ratio > 0) {
                            $slideAspectVal = (float)$item->aspect_ratio;
                            $slideAspectCss = ($slideAspectVal >= 0.92 && $slideAspectVal <= 1.08) ? '1 / 1' : $slideAspectVal;
                        }
                    }

                    if (!$slideAspectVal && !$isVid && !empty($item->file_path) && !str_starts_with($item->file_path, 'http')) {
                        $cleanRel = ltrim(str_replace('public/', '', $item->file_path), '/');
                        if (file_exists(public_path($cleanRel))) {
                            $sz = @getimagesize(public_path($cleanRel));
                            if ($sz && !empty($sz[0]) && !empty($sz[1])) {
                                $itemW = $sz[0];
                                $itemH = $sz[1];
                                $slideAspectVal = (float)$itemW / (float)$itemH;
                                $slideAspectCss = $itemW . ' / ' . $itemH;
                            }
                        }
                    }

                    if ($slideAspectVal) {
                        if ($slideAspectVal >= 0.92 && $slideAspectVal <= 1.08) {
                            $slideOrientation = 'square';
                        } elseif ($slideAspectVal < 0.92) {
                            $slideOrientation = 'portrait';
                        } else {
                            $slideOrientation = 'landscape';
                        }
                    }
                @endphp
                <div class="prompt-carousel-slide {{ $idx === 0 ? 'active' : '' }} aspect-{{ $slideOrientation }}" 
                     data-slide-index="{{ $idx }}" 
                     data-media-type="{{ $isVid ? 'video' : 'image' }}"
                     @if (!$isVid) data-img-src="{{ !empty($src) ? $src : $skill->cover_image_url }}" @endif
                     data-aspect-ratio="{{ $slideAspectCss }}"
                     data-orientation="{{ $slideOrientation }}"
                     aria-hidden="{{ $idx === 0 ? 'false' : 'true' }}"
                     style="height: 100%; width: 100%;">
                    <a href="{{ url('skills/' . $skill->slug) }}" class="d-block w-100 h-100 text-decoration-none position-relative overflow-hidden skill-card-media-link" style="display: flex; align-items: center; justify-content: center; background-color: transparent;">
                        @if ($isVid)
                            <video src="{{ $src }}#t=0.001" 
                                   @if ($hasValidPoster) poster="{{ $posterImage }}" @endif
                                   preload="{{ $idx === 0 ? 'metadata' : 'none' }}" 
                                   muted 
                                   playsinline 
                                   loop
                                   class="w-100 h-100 d-block skill-gallery-video skill-card-video" 
                                   style="object-fit: contain; pointer-events: none;" 
                                   onloadedmetadata="if(window.detectSkillVideoAspect) window.detectSkillVideoAspect(this);">
                            </video>
                            
                            <div class="skill-video-play-badge position-absolute top-50 start-50 translate-middle rounded-circle d-flex align-items-center justify-content-center shadow-lg" 
                                 style="width: 46px; height: 46px; pointer-events: none; border: 2px solid rgba(255, 255, 255, 0.4); background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(8px); transition: transform 0.2s ease, opacity 0.2s ease;">
                                <i class="bi bi-play-fill fs-4 text-white" style="margin-left: 2px;"></i>
                            </div>
                            <span class="badge position-absolute px-2.5 py-1 small rounded-pill d-inline-flex align-items-center gap-1 shadow-sm" 
                                  style="z-index: 12; bottom: 12px; left: 14px; background: rgba(220, 38, 38, 0.9); backdrop-filter: blur(6px); color: #ffffff; font-size: 0.7rem; font-weight: 700; border: 1px solid rgba(255, 255, 255, 0.25);">
                                <i class="bi bi-camera-video-fill"></i> Motion
                            </span>
                        @else
                            <img @if ($idx === 0) src="{{ !empty($src) ? $src : $skill->cover_image_url }}" @endif
                                 alt="{{ $item->title ?? $skill->title }} - Angle {{ $idx + 1 }}" 
                                 class="w-100 h-100 d-block skill-gallery-img" 
                                 style="object-fit: contain;" 
                                 onload="if(window.detectSkillCardAspect) window.detectSkillCardAspect(this);"
                                 onerror="this.onerror=null; this.src='{{ $skill->cover_image_url }}';"
                                 loading="{{ $idx === 0 ? 'eager' : 'lazy' }}">
                        @endif
                    </a>
                </div>
            @empty
                <div class="prompt-carousel-slide active" data-slide-index="0" style="height: 100%; width: 100%;">
                    <a href="{{ url('skills/' . $skill->slug) }}" class="d-block w-100 h-100 text-decoration-none" style="display: flex; align-items: center; justify-content: center; background-color: transparent;">
                        <img src="{{ $skill->cover_image_url }}" 
                             alt="{{ $skill->title }}" 
                             class="w-100 h-100 d-block skill-gallery-img" 
                             style="object-fit: contain;"
                             onload="if(window.detectSkillCardAspect) window.detectSkillCardAspect(this);">
                    </a>
                </div>
            @endforelse
        </div>

        @if ($count > 1)
            <!-- Left Navigation Arrow -->
            <button type="button" class="btn prompt-carousel-arrow prompt-carousel-prev" data-action="prev" aria-label="Previous example" title="Previous example">
                <i class="bi bi-chevron-left"></i>
            </button>

            <!-- Right Navigation Arrow -->
            <button type="button" class="btn prompt-carousel-arrow prompt-carousel-next" data-action="next" aria-label="Next example" title="Next example">
                <i class="bi bi-chevron-right"></i>
            </button>

            <!-- Indicator Dots (Active is elongated pill, inactive are small circles) -->
            <div class="prompt-carousel-dots d-flex align-items-center gap-1.5 position-absolute start-50 translate-middle-x" style="z-index: 10; bottom: 12px;">
                @foreach ($gallery as $idx => $item)
                    <span class="prompt-carousel-dot {{ $idx === 0 ? 'active' : '' }}" data-dot-index="{{ $idx }}"></span>
                @endforeach
            </div>
        @endif
    </div>

@elseif ($mode === 'modal')
    <!-- ==========================================
         SKILL QUICK VIEW MODAL GALLERY (Mode: Modal)
         ========================================== -->
    <div class="skill-modal-gallery w-100" id="{{ $galleryId }}">
        <div class="prompt-card-carousel position-relative w-100 rounded-4 overflow-hidden mb-3" 
             data-current-slide="0" 
             data-total-slides="{{ $count }}" 
             style="background-color: #ffffff; border: 2.5px solid #ffffff;">
            
            <div class="prompt-carousel-track w-100 position-relative">
                @foreach ($gallery as $idx => $item)
                    @php
                        $isVid = !empty($item->is_video) || ($item->media_type ?? '') === 'video';
                        if (!$isVid && !empty($item->file_path)) {
                            $rawExt = strtolower(pathinfo(parse_url($item->file_path, PHP_URL_PATH) ?: $item->file_path, PATHINFO_EXTENSION));
                            $isVid = in_array($rawExt, ['mp4', 'webm', 'mov', 'm4v', 'ogg']);
                        }
                        $src = $item->url ?? $item->file_path;
                        $thumb = !empty($item->thumbnail_url) ? $item->thumbnail_url : null;

                        // Check if $thumb is a genuine image URL
                        $hasImageThumb = false;
                        if (!empty($thumb)) {
                            $thumbPathOnly = parse_url($thumb, PHP_URL_PATH) ?: $thumb;
                            $thumbExt = strtolower(pathinfo($thumbPathOnly, PATHINFO_EXTENSION));
                            $hasImageThumb = in_array($thumbExt, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'avif']);
                        }

                        $posterImage = ($isVid && $hasImageThumb) ? $thumb : '';
                        $hasValidPoster = !empty($posterImage);

                        // Server-side aspect ratio detection
                        $itemW = $item->width ?? null;
                        $itemH = $item->height ?? null;
                        $aspectRatioVal = null;
                        $aspectCss = '';
                        $orientation = 'square';

                        if ($isVid) {
                            $aspectRatioVal = 16 / 9;
                            $aspectCss = '16 / 9';
                            $orientation = 'landscape';
                        } elseif (!empty($itemW) && !empty($itemH) && $itemW > 0 && $itemH > 0) {
                            $aspectRatioVal = (float)$itemW / (float)$itemH;
                            $aspectCss = $itemW . ' / ' . $itemH;
                        } elseif (!empty($item->aspect_ratio)) {
                            if (str_contains($item->aspect_ratio, ':')) {
                                $parts = explode(':', $item->aspect_ratio);
                                if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1]) && (float)$parts[1] > 0) {
                                    $aspectRatioVal = (float)$parts[0] / (float)$parts[1];
                                    $aspectCss = $parts[0] . ' / ' . $parts[1];
                                }
                            } elseif (is_numeric($item->aspect_ratio) && (float)$item->aspect_ratio > 0) {
                                $aspectRatioVal = (float)$item->aspect_ratio;
                                $aspectCss = ($aspectRatioVal >= 0.92 && $aspectRatioVal <= 1.08) ? '1 / 1' : $aspectRatioVal;
                            }
                        }

                        if (!$aspectRatioVal && !$isVid && !empty($item->file_path) && !str_starts_with($item->file_path, 'http')) {
                            $cleanRel = ltrim(str_replace('public/', '', $item->file_path), '/');
                            if (file_exists(public_path($cleanRel))) {
                                $sz = @getimagesize(public_path($cleanRel));
                                if ($sz && !empty($sz[0]) && !empty($sz[1])) {
                                    $itemW = $sz[0];
                                    $itemH = $sz[1];
                                    $aspectRatioVal = (float)$itemW / (float)$itemH;
                                    $aspectCss = $itemW . ' / ' . $itemH;
                                }
                            }
                        }

                        if ($aspectRatioVal) {
                            if ($aspectRatioVal >= 0.92 && $aspectRatioVal <= 1.08) {
                                $orientation = 'square';
                            } elseif ($aspectRatioVal < 0.92) {
                                $orientation = 'portrait';
                            } else {
                                $orientation = 'landscape';
                            }
                        }
                    @endphp
                    <div class="prompt-carousel-slide {{ $idx === 0 ? 'active' : '' }}" 
                         data-slide-index="{{ $idx }}"
                         data-media-type="{{ $isVid ? 'video' : 'image' }}">
                        <div class="skill-modal-stage d-flex align-items-center justify-content-center position-relative overflow-hidden aspect-{{ $orientation }}" 
                             data-slide-stage="{{ $idx }}"
                             data-orientation="{{ $orientation }}"
                             @if($aspectCss) style="aspect-ratio: {{ $aspectCss }}; background: #0b0f17;" @else style="background: #0b0f17;" @endif>
                            @if ($isVid)
                                @if ($hasValidPoster)
                                    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none" style="z-index: 1;">
                                        <img src="{{ $posterImage }}" alt="" class="w-100 h-100 object-fit-cover" style="filter: blur(35px) brightness(0.65) saturate(1.2); transform: scale(1.2); opacity: 0.8;" aria-hidden="true">
                                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3);"></div>
                                    </div>
                                @else
                                    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none" style="z-index: 1; background: radial-gradient(circle at center, #1e293b 0%, #0b0f17 100%);"></div>
                                @endif
                                <video src="{{ $src }}" 
                                       @if ($hasValidPoster) poster="{{ $posterImage }}" @endif
                                       controls 
                                       playsinline 
                                       preload="metadata" 
                                       class="position-relative w-100 h-100 object-fit-contain skill-main-video" 
                                       style="max-height: 440px; z-index: 2;"
                                       onloadedmetadata="if(window.detectSkillVideoAspect) window.detectSkillVideoAspect(this);">
                                    <source src="{{ $src }}" type="video/mp4">
                                    Your browser does not support HTML5 video.
                                </video>
                            @else
                                <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none" style="z-index: 1;">
                                    <img src="{{ $src }}" alt="" class="w-100 h-100 object-fit-cover" style="filter: blur(35px) brightness(1.08) saturate(1.1); transform: scale(1.2); opacity: 0.25;" aria-hidden="true">
                                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(255, 255, 255, 0.45);"></div>
                                </div>
                                <img src="{{ $src }}" 
                                     alt="{{ $item->title ?? $skill->title }}" 
                                     class="skill-modal-main-img position-relative w-100 h-100 d-block object-fit-contain mx-auto shadow-sm" 
                                     style="max-width: 100%; max-height: 440px; z-index: 2;"
                                     onload="if(window.detectSkillMediaAspect) window.detectSkillMediaAspect(this);"
                                     onerror="this.onerror=null; this.src='{{ $skill->cover_image_url }}';"
                                     loading="{{ $idx === 0 ? 'eager' : 'lazy' }}">
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($count > 1)
                <!-- Navigation Arrows -->
                <button type="button" class="btn prompt-carousel-arrow prompt-carousel-prev" data-action="prev" aria-label="Previous">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button" class="btn prompt-carousel-arrow prompt-carousel-next" data-action="next" aria-label="Next">
                    <i class="bi bi-chevron-right"></i>
                </button>

                <!-- Dots -->
                <div class="prompt-carousel-dots d-flex align-items-center gap-1 position-absolute bottom-0 start-50 translate-middle-x mb-2" style="z-index: 10;">
                    @foreach ($gallery as $idx => $item)
                        <span class="prompt-carousel-dot {{ $idx === 0 ? 'active' : '' }}" data-dot-index="{{ $idx }}"></span>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($count > 1)
            <!-- Modal Mini-Thumbnails Strip -->
            <div class="skill-modal-thumbnails d-flex gap-2 overflow-x-auto py-2 px-1 custom-scrollbar w-100">
                @foreach ($gallery as $idx => $item)
                    @php
                        $isVid = !empty($item->is_video) || ($item->media_type ?? '') === 'video';
                        if (!$isVid && !empty($item->file_path)) {
                            $rawExt = strtolower(pathinfo(parse_url($item->file_path, PHP_URL_PATH) ?: $item->file_path, PATHINFO_EXTENSION));
                            $isVid = in_array($rawExt, ['mp4', 'webm', 'mov', 'm4v', 'ogg']);
                        }
                        $src = $item->url ?? $item->file_path;
                        $thumb = !empty($item->thumbnail_url) ? $item->thumbnail_url : ($item->url ?? $item->file_path);

                        // Check if $thumb is a genuine image URL
                        $thumbPathOnly = parse_url($thumb, PHP_URL_PATH) ?: $thumb;
                        $thumbExt = strtolower(pathinfo($thumbPathOnly, PATHINFO_EXTENSION));
                        $hasImageThumb = in_array($thumbExt, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'avif']);

                        $posterImage = $hasImageThumb ? $thumb : ($skill->cover_image_url ?? '');
                        $posterPathOnly = parse_url($posterImage, PHP_URL_PATH) ?: $posterImage;
                        $posterExt = strtolower(pathinfo($posterPathOnly, PATHINFO_EXTENSION));
                        $hasValidPoster = in_array($posterExt, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'avif']);

                        // Thumb aspect ratio
                        $thumbW = $item->width ?? null;
                        $thumbH = $item->height ?? null;
                        $thumbRatioVal = null;
                        $thumbAspectCss = '';
                        $thumbOrientation = 'square';

                        if ($isVid) {
                            $thumbRatioVal = 16 / 9;
                            $thumbAspectCss = '16 / 9';
                            $thumbOrientation = 'landscape';
                        } elseif (!empty($thumbW) && !empty($thumbH) && $thumbW > 0 && $thumbH > 0) {
                            $thumbRatioVal = (float)$thumbW / (float)$thumbH;
                            $thumbAspectCss = $thumbW . ' / ' . $thumbH;
                        } elseif (!empty($item->aspect_ratio)) {
                            if (str_contains($item->aspect_ratio, ':')) {
                                $parts = explode(':', $item->aspect_ratio);
                                if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1]) && (float)$parts[1] > 0) {
                                    $thumbRatioVal = (float)$parts[0] / (float)$parts[1];
                                    $thumbAspectCss = $parts[0] . ' / ' . $parts[1];
                                }
                            } elseif (is_numeric($item->aspect_ratio) && (float)$item->aspect_ratio > 0) {
                                $thumbRatioVal = (float)$item->aspect_ratio;
                                $thumbAspectCss = ($thumbRatioVal >= 0.92 && $thumbRatioVal <= 1.08) ? '1 / 1' : $thumbRatioVal;
                            }
                        }

                        if (!$thumbRatioVal && !$isVid && !empty($item->file_path) && !str_starts_with($item->file_path, 'http')) {
                            $cleanRel = ltrim(str_replace('public/', '', $item->file_path), '/');
                            if (file_exists(public_path($cleanRel))) {
                                $sz = @getimagesize(public_path($cleanRel));
                                if ($sz && !empty($sz[0]) && !empty($sz[1])) {
                                    $thumbW = $sz[0];
                                    $thumbH = $sz[1];
                                    $thumbRatioVal = (float)$thumbW / (float)$thumbH;
                                    $thumbAspectCss = $thumbW . ' / ' . $thumbH;
                                }
                            }
                        }

                        if ($thumbRatioVal) {
                            if ($thumbRatioVal >= 0.92 && $thumbRatioVal <= 1.08) {
                                $thumbOrientation = 'square';
                            } elseif ($thumbRatioVal < 0.92) {
                                $thumbOrientation = 'portrait';
                            } else {
                                $thumbOrientation = 'landscape';
                            }
                        }
                    @endphp
                    <div class="skill-gallery-thumb-item rounded-3 position-relative aspect-{{ $thumbOrientation }} {{ $idx === 0 ? 'border-primary ring-2 active-thumb' : '' }}" 
                         data-gallery-target="{{ $galleryId }}" 
                         data-target-index="{{ $idx }}"
                         data-is-video="{{ $isVid ? 'true' : 'false' }}"
                         data-orientation="{{ $thumbOrientation }}"
                         style="{{ $thumbAspectCss ? 'aspect-ratio: ' . $thumbAspectCss . ';' : '' }} height: 64px; width: auto; flex-shrink: 0; cursor: pointer; background: #0b0f17; border: 2.5px solid #ffffff; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(0, 0, 0, 0.08);">
                        @if ($isVid && !$hasValidPoster)
                            <video src="{{ $src }}#t=0.001" 
                                   preload="metadata" 
                                   muted 
                                   playsinline 
                                   class="w-100 h-100 d-block object-fit-cover pointer-events-none skill-thumb-video" 
                                   style="object-fit: cover;">
                            </video>
                        @else
                            <img src="{{ $hasValidPoster ? $posterImage : $skill->cover_image_url }}" 
                                 alt="{{ $item->title ?? 'Thumbnail ' . ($idx + 1) }}" 
                                 class="w-100 h-100 d-block" 
                                 style="object-fit: contain;" 
                                 onload="if(window.onSkillModalThumbLoad) window.onSkillModalThumbLoad(this);" 
                                 onerror="this.onerror=null; this.src='{{ $skill->cover_image_url }}';">
                        @endif
                        @if ($isVid)
                            <div class="position-absolute top-50 start-50 translate-middle text-white small pointer-events-none shadow" style="z-index: 3;">
                                <div class="rounded-circle bg-danger bg-opacity-90 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                                    <i class="bi bi-play-fill text-white fs-6" style="margin-left: 1px;"></i>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

@elseif ($mode === 'detail')
    <!-- ==========================================
         SKILL DETAIL PAGE GALLERY (Mode: Detail)
         Dynamic Aspect Ratio, Zero Cropping, Full Visibility
         ========================================== -->
    <div class="skill-detail-gallery w-100 mb-4" id="{{ $galleryId }}">
        <div class="prompt-card-carousel position-relative w-100 rounded-4 overflow-hidden mb-3 shadow-sm border border-secondary border-opacity-25" 
             data-current-slide="0" 
             data-total-slides="{{ $count }}" 
             style="background-color: #ffffff;">
            
            <!-- Slide Counter Badge (Top Right) -->
            <div class="position-absolute top-0 end-0 m-3 z-3" style="pointer-events: none;">
                <span class="badge bg-dark bg-opacity-75 text-white backdrop-blur rounded-pill px-3 py-1.5 border border-white border-opacity-25 small skill-gallery-counter">
                    <span class="skill-counter-current">1</span> / {{ $count }}
                </span>
            </div>

            <div class="prompt-carousel-track w-100 position-relative">
                @forelse ($gallery as $idx => $item)
                    @php
                        $isVid = !empty($item->is_video) || ($item->media_type ?? '') === 'video';
                        if (!$isVid && !empty($item->file_path)) {
                            $rawExt = strtolower(pathinfo(parse_url($item->file_path, PHP_URL_PATH) ?: $item->file_path, PATHINFO_EXTENSION));
                            $isVid = in_array($rawExt, ['mp4', 'webm', 'mov', 'm4v', 'ogg']);
                        }
                        $src = $item->url ?? $item->file_path;
                        $thumb = !empty($item->thumbnail_url) ? $item->thumbnail_url : null;

                        // Check if $thumb is a genuine image URL
                        $hasImageThumb = false;
                        if (!empty($thumb)) {
                            $thumbPathOnly = parse_url($thumb, PHP_URL_PATH) ?: $thumb;
                            $thumbExt = strtolower(pathinfo($thumbPathOnly, PATHINFO_EXTENSION));
                            $hasImageThumb = in_array($thumbExt, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'avif']);
                        }

                        $posterImage = ($isVid && $hasImageThumb) ? $thumb : '';
                        $hasValidPoster = !empty($posterImage);

                        // Server-side aspect ratio detection for detail slide
                        $itemW = $item->width ?? null;
                        $itemH = $item->height ?? null;
                        $aspectRatioVal = null;
                        $aspectCss = '';
                        $orientation = 'square';

                        if ($isVid) {
                            $aspectRatioVal = 16 / 9;
                            $aspectCss = '16 / 9';
                            $orientation = 'landscape';
                        } elseif (!empty($itemW) && !empty($itemH) && $itemW > 0 && $itemH > 0) {
                            $aspectRatioVal = (float)$itemW / (float)$itemH;
                            $aspectCss = $itemW . ' / ' . $itemH;
                        } elseif (!empty($item->aspect_ratio)) {
                            if (str_contains($item->aspect_ratio, ':')) {
                                $parts = explode(':', $item->aspect_ratio);
                                if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1]) && (float)$parts[1] > 0) {
                                    $aspectRatioVal = (float)$parts[0] / (float)$parts[1];
                                    $aspectCss = $parts[0] . ' / ' . $parts[1];
                                }
                            } elseif (is_numeric($item->aspect_ratio) && (float)$item->aspect_ratio > 0) {
                                $aspectRatioVal = (float)$item->aspect_ratio;
                                $aspectCss = ($aspectRatioVal >= 0.92 && $aspectRatioVal <= 1.08) ? '1 / 1' : $aspectRatioVal;
                            }
                        }

                        if (!$aspectRatioVal && !$isVid && !empty($item->file_path) && !str_starts_with($item->file_path, 'http')) {
                            $cleanRel = ltrim(str_replace('public/', '', $item->file_path), '/');
                            if (file_exists(public_path($cleanRel))) {
                                $sz = @getimagesize(public_path($cleanRel));
                                if ($sz && !empty($sz[0]) && !empty($sz[1])) {
                                    $itemW = $sz[0];
                                    $itemH = $sz[1];
                                    $aspectRatioVal = (float)$itemW / (float)$itemH;
                                    $aspectCss = $itemW . ' / ' . $itemH;
                                }
                            }
                        }

                        if ($aspectRatioVal) {
                            if ($aspectRatioVal >= 0.92 && $aspectRatioVal <= 1.08) {
                                $orientation = 'square';
                            } elseif ($aspectRatioVal < 0.92) {
                                $orientation = 'portrait';
                            } else {
                                $orientation = 'landscape';
                            }
                        }
                    @endphp
                    <div class="prompt-carousel-slide {{ $idx === 0 ? 'active' : '' }}" 
                         data-slide-index="{{ $idx }}" 
                         data-media-type="{{ $isVid ? 'video' : 'image' }}"
                         data-aspect-ratio="{{ $aspectCss }}"
                         data-orientation="{{ $orientation }}">
                        
                        <div class="skill-detail-stage position-relative w-100 overflow-hidden d-flex align-items-center justify-content-center mx-auto aspect-{{ $orientation }}" 
                             @if($aspectCss) style="aspect-ratio: {{ $aspectCss }}; background: #0b0f17;" @else style="background: #0b0f17;" @endif>
                            @if ($isVid)
                                <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none" style="z-index: 1; background: radial-gradient(circle at center, #1e293b 0%, #0b0f17 100%);"></div>
                                <video src="{{ $src }}" 
                                       @if ($hasValidPoster) poster="{{ $posterImage }}" @endif
                                       controls 
                                       playsinline 
                                       preload="auto" 
                                       class="w-100 h-100 object-fit-contain d-block mx-auto position-relative skill-main-video" 
                                       style="max-height: 480px; z-index: 2;"
                                       onloadedmetadata="if(window.detectSkillVideoAspect) window.detectSkillVideoAspect(this);">
                                    <source src="{{ $src }}" type="video/mp4">
                                    Your browser does not support HTML5 video.
                                </video>
                            @else
                                <!-- Dynamic Ambient Blurred Backdrop Layer matching the photo colors -->
                                <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none" style="z-index: 1;">
                                    <img src="{{ $src }}" 
                                         alt="" 
                                         class="w-100 h-100 object-fit-cover" 
                                         style="filter: blur(44px) brightness(1.05) saturate(1.15); transform: scale(1.22); opacity: 0.2;" 
                                         aria-hidden="true">
                                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(255, 255, 255, 0.45);"></div>
                                </div>

                                <!-- Sharp Foreground Image (Preserving Native Aspect Ratio - Complete & Uncropped) with Lightbox trigger -->
                                <a href="{{ $src }}" 
                                   class="glightbox skill-detail-lightbox-link d-flex align-items-center justify-content-center w-100 h-100 text-decoration-none position-relative" 
                                   style="cursor: zoom-in; z-index: 2;" 
                                   data-gallery="skill-gallery-{{ $skill->id }}">
                                    <img src="{{ $src }}" 
                                         alt="{{ $item->title ?? $skill->title }} - Showcase View {{ $idx + 1 }}" 
                                         class="skill-detail-main-img position-relative w-100 h-100 d-block object-fit-contain mx-auto shadow-sm" 
                                         style="max-width: 100%; max-height: 480px;" 
                                         onload="if(window.detectSkillDetailAspect) window.detectSkillDetailAspect(this);"
                                         loading="{{ $idx === 0 ? 'eager' : 'lazy' }}">
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="prompt-carousel-slide active" data-slide-index="0">
                        <div class="skill-detail-stage position-relative w-100 overflow-hidden d-flex align-items-center justify-content-center mx-auto aspect-square" style="aspect-ratio: 1 / 1;">
                            <a href="{{ $skill->cover_image_url }}" 
                               class="glightbox skill-detail-lightbox-link d-flex align-items-center justify-content-center w-100 h-100 text-decoration-none position-relative" 
                               style="cursor: zoom-in; z-index: 2;" 
                               data-gallery="skill-gallery-{{ $skill->id }}">
                                <img src="{{ $skill->cover_image_url }}" 
                                     alt="{{ $skill->title }}" 
                                     class="skill-detail-main-img position-relative w-100 h-100 d-block object-fit-contain mx-auto shadow-sm" 
                                     style="max-width: 100%; max-height: 480px;"
                                     onload="if(window.detectSkillDetailAspect) window.detectSkillDetailAspect(this);">
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($count > 1)
                <!-- Navigation Arrows -->
                <button type="button" class="btn prompt-carousel-arrow prompt-carousel-prev" data-action="prev" aria-label="Previous showcase angle" title="Previous angle">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button" class="btn prompt-carousel-arrow prompt-carousel-next" data-action="next" aria-label="Next showcase angle" title="Next angle">
                    <i class="bi bi-chevron-right"></i>
                </button>

                <!-- Indicator Dots -->
                <div class="prompt-carousel-dots d-flex align-items-center gap-1.5 position-absolute bottom-0 start-50 translate-middle-x mb-3" style="z-index: 10;">
                    @foreach ($gallery as $idx => $item)
                        <span class="prompt-carousel-dot {{ $idx === 0 ? 'active' : '' }}" data-dot-index="{{ $idx }}"></span>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($count > 1)
            <!-- Thumbnails Preview Strip (Dynamic Aspect Ratios & Contain to Prevent Cropping) -->
            <div class="mt-4 pt-1">
                <div class="small fw-semibold text-muted mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-grid me-1 text-primary"></i> Example Output Variations ({{ $count }} assets):
                </div>
                <div class="skill-detail-thumbnails d-flex align-items-center flex-nowrap overflow-x-auto pb-2 custom-scrollbar" style="gap: 12px; padding: 4px;">
                    @foreach ($gallery as $idx => $item)
                        @php
                            $isVid = !empty($item->is_video) || ($item->media_type ?? '') === 'video';
                            if (!$isVid && !empty($item->file_path)) {
                                $rawExt = strtolower(pathinfo(parse_url($item->file_path, PHP_URL_PATH) ?: $item->file_path, PATHINFO_EXTENSION));
                                $isVid = in_array($rawExt, ['mp4', 'webm', 'mov', 'm4v', 'ogg']);
                            }
                            $src = $item->url ?? $item->file_path;
                            $thumb = !empty($item->thumbnail_url) ? $item->thumbnail_url : ($item->url ?? $item->file_path);

                            // Check if $thumb is a genuine image URL
                            $thumbPathOnly = parse_url($thumb, PHP_URL_PATH) ?: $thumb;
                            $thumbExt = strtolower(pathinfo($thumbPathOnly, PATHINFO_EXTENSION));
                            $hasImageThumb = in_array($thumbExt, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'avif']);

                            $posterImage = $hasImageThumb ? $thumb : ($skill->cover_image_url ?? '');
                            $posterPathOnly = parse_url($posterImage, PHP_URL_PATH) ?: $posterImage;
                            $posterExt = strtolower(pathinfo($posterPathOnly, PATHINFO_EXTENSION));
                            $hasValidPoster = in_array($posterExt, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'avif']);

                            // Thumb aspect ratio
                            $thumbW = $item->width ?? null;
                            $thumbH = $item->height ?? null;
                            $thumbRatioVal = null;
                            $thumbAspectCss = '';
                            $thumbOrientation = 'square';

                            if ($isVid) {
                                $thumbRatioVal = 16 / 9;
                                $thumbAspectCss = '16 / 9';
                                $thumbOrientation = 'landscape';
                            } elseif (!empty($thumbW) && !empty($thumbH) && $thumbW > 0 && $thumbH > 0) {
                                $thumbRatioVal = (float)$thumbW / (float)$thumbH;
                                $thumbAspectCss = $thumbW . ' / ' . $thumbH;
                            } elseif (!empty($item->aspect_ratio)) {
                                if (str_contains($item->aspect_ratio, ':')) {
                                    $parts = explode(':', $item->aspect_ratio);
                                    if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1]) && (float)$parts[1] > 0) {
                                        $thumbRatioVal = (float)$parts[0] / (float)$parts[1];
                                        $thumbAspectCss = $parts[0] . ' / ' . $parts[1];
                                    }
                                } elseif (is_numeric($item->aspect_ratio) && (float)$item->aspect_ratio > 0) {
                                    $thumbRatioVal = (float)$item->aspect_ratio;
                                    $thumbAspectCss = ($thumbRatioVal >= 0.92 && $thumbRatioVal <= 1.08) ? '1 / 1' : $thumbRatioVal;
                                }
                            }

                            if (!$thumbRatioVal && !$isVid && !empty($item->file_path) && !str_starts_with($item->file_path, 'http')) {
                                $cleanRel = ltrim(str_replace('public/', '', $item->file_path), '/');
                                if (file_exists(public_path($cleanRel))) {
                                    $sz = @getimagesize(public_path($cleanRel));
                                    if ($sz && !empty($sz[0]) && !empty($sz[1])) {
                                        $thumbW = $sz[0];
                                        $thumbH = $sz[1];
                                        $thumbRatioVal = (float)$thumbW / (float)$thumbH;
                                        $thumbAspectCss = $thumbW . ' / ' . $thumbH;
                                    }
                                }
                            }

                            if ($thumbRatioVal) {
                                if ($thumbRatioVal >= 0.92 && $thumbRatioVal <= 1.08) {
                                    $thumbOrientation = 'square';
                                } elseif ($thumbRatioVal < 0.92) {
                                    $thumbOrientation = 'portrait';
                                } else {
                                    $thumbOrientation = 'landscape';
                                }
                            }
                        @endphp
                        <div class="skill-gallery-thumb-item rounded-3 position-relative aspect-{{ $thumbOrientation }} {{ $idx === 0 ? 'border-primary ring-2 active-thumb' : '' }}" 
                             data-gallery-target="{{ $galleryId }}" 
                             data-target-index="{{ $idx }}"
                             data-is-video="{{ $isVid ? 'true' : 'false' }}"
                             data-orientation="{{ $thumbOrientation }}"
                             title="{{ $isVid ? 'Click to Play Video Demonstration' : 'Variation ' . ($idx + 1) }}"
                             style="{{ $thumbAspectCss ? 'aspect-ratio: ' . $thumbAspectCss . ';' : '' }} height: 64px; width: auto; min-width: 48px; background: #0b0f17;">
                            @if ($isVid && !$hasValidPoster)
                                <video src="{{ $src }}#t=0.001" 
                                       preload="metadata" 
                                       muted 
                                       playsinline 
                                       class="w-100 h-100 d-block object-fit-cover pointer-events-none skill-thumb-video" 
                                       style="object-fit: cover;">
                                </video>
                            @else
                                <img src="{{ $hasValidPoster ? $posterImage : $skill->cover_image_url }}" 
                                     alt="{{ $isVid ? 'Video Preview' : 'Variation ' . ($idx + 1) }}" 
                                     class="w-100 h-100 d-block" 
                                     style="object-fit: contain;"
                                     onload="if(window.onSkillDetailThumbLoad) window.onSkillDetailThumbLoad(this);"
                                     onerror="this.onerror=null; this.src='{{ $skill->cover_image_url }}';">
                            @endif
                            @if ($isVid)
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center pointer-events-none" style="background: rgba(0, 0, 0, 0.4); z-index: 3;">
                                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center shadow" style="width: 26px; height: 26px;">
                                        <i class="bi bi-play-fill fs-5" style="margin-left: 2px;"></i>
                                    </div>
                                    <span class="badge bg-dark bg-opacity-75 text-white mt-1 px-1.5 py-0.5" style="font-size: 0.6rem; letter-spacing: 0.3px;">VIDEO</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endif

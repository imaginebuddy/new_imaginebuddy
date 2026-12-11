<div id="{{ isset($imgFeatured) ? 'imagesFlexFeatured' : 'imagesFlex' }}" class="flex-images d-block">
	@foreach ($images as $image)

		@php
			$colors = explode(",", $image->colors);
			$color = $colors[0] ?? 'e4e4e4';

			if ($image->extension == 'png') {
				$background = 'background: url('.url('public/img/pixel.gif').') repeat center center #e4e4e4;';
			} else {
				$background = 'background-color: #'.$color.';';
			}

			$stockImage = $image->stock ? ($image->stock->where('type', 'small')->first() ?: ($image->stock->where('type', 'medium')->first() ?: $image->stock->first())) : null;
			$cardWidth  = null;
			$cardHeight = null;
			if ($stockImage && !empty($stockImage->resolution)) {
				$resParts = explode('x', $stockImage->resolution);
				if (!empty($resParts[0]) && !empty($resParts[1])) {
					$cardWidth  = (int) $resParts[0];
					$cardHeight = (int) $resParts[1];
				}
			}

			$aspectRatioStyle = ($cardWidth && $cardHeight) ? "aspect-ratio: {$cardWidth} / {$cardHeight};" : "";
			$dataW = $cardWidth ?: 480;
			$dataH = $cardHeight ?: 640;

			$previewName = $image->preview ?: ($stockImage ? $stockImage->name : '');
			$previewUrl  = $image->preview ? Storage::url(config('path.preview').$image->preview) : ($stockImage ? url('files/preview/'.$stockImage->resolution, $stockImage->name).'?size=medium&type='.$image->item_for_sale : asset('public/uploads/preview/' . $previewName));

			$exampleImages = $image->examples ? $image->examples->filter(function($ex) {
				return !empty($ex->file);
			}) : collect();

			$hasExamples = $exampleImages->isNotEmpty();
			$slides = collect();
			if ($hasExamples) {
				if ($previewUrl) {
					$slides->push($previewUrl);
				}
				foreach ($exampleImages as $ex) {
					$slides->push(Storage::url(config('path.examples') . $ex->file));
				}
			}
		@endphp

		<div class="item position-relative d-block text-decoration-none prompt-card-masonry-wrapper" data-infinite-id="img-{{ $image->id }}" data-w="{{$dataW}}" data-h="{{$dataH}}">
			<div class="card rounded-4 overflow-hidden d-flex flex-column p-2 shadow-sm hovercard prompt-card-item prompt-card-bg">
				
				<!-- 1. Top Image Section with Badges Overlay -->
				<div class="position-relative overflow-hidden w-100 rounded-4 prompt-card-media-wrapper" style="{{$background}} {{$aspectRatioStyle}}">
					<!-- Top Badges Overlay -->
					<div class="prompt-card-top-bar d-flex justify-content-between align-items-center position-absolute top-0 start-0 w-100 p-2.5 p-sm-3" style="z-index: 15; pointer-events: none;">
						<!-- Top Left Badges: Free Tag + Category/Model -->
						<div class="d-inline-flex align-items-center gap-1.5 flex-wrap" style="pointer-events: auto; max-width: calc(100% - 44px);">
							@if ($image->item_for_sale == 'free')
								<span class="badge prompt-free-badge rounded-pill shadow-sm d-inline-flex align-items-center">
									Free
								</span>
							@endif

							<!-- Translucent Glass Badge: Category/Model -->
							<span class="badge prompt-glass-badge rounded-pill px-2.5 py-1 text-capitalize d-inline-flex align-items-center gap-1">
								@if ($image->item_for_sale == 'sale')
									<i class="fa fa-crown text-warning me-1" title="Premium Prompt"></i>
								@endif
								@if ($image->category)
									{{ ucfirst(strtolower($image->category->name)) }}
								@elseif ($image->ai_model)
									{{ ucfirst(strtolower($image->ai_model)) }}
								@else
									Prompt
								@endif
							</span>
						</div>

						<!-- Top Right White Circle: Heart Icon + Count -->
						<div class="prompt-badge-circle fw-bold rounded-circle shadow-sm d-flex flex-column align-items-center justify-content-center" style="pointer-events: auto; width: 34px; height: 34px;">
							<i class="bi bi-heart text-danger" style="font-size: 12px; line-height: 1;"></i>
							<span class="small lh-1 prompt-badge-circle-text" style="font-size: 9.5px; font-weight: 700; margin-top: 1px;">{{ Helper::formatNumber($image->likes()->count() ?: $image->copies_count) }}</span>
						</div>
					</div>

					@if (!$hasExamples)
						<!-- Full Cover Image Link (Original untouched layout) -->
						<a href="{{ url('prompt', $image->slug) }}" class="d-block w-100 text-decoration-none">
							<img alt="{{ $image->title }}" class="previewImage prompt-card-img rounded-4" src="{{ $previewUrl }}" data-src="{{ $previewUrl }}" style="width: 100%; height: auto; display: block;" />
						</a>
					@else
						<!-- Image Carousel Showcase for Example Images -->
						<div class="prompt-card-carousel position-relative w-100 overflow-hidden rounded-4" data-current-slide="0" data-total-slides="{{ $slides->count() }}" style="{{$aspectRatioStyle}}">
							<div class="prompt-carousel-track w-100 position-relative">
								@foreach ($slides as $idx => $slideUrl)
									<a href="{{ url('prompt', $image->slug) }}" class="prompt-carousel-slide d-block w-100 text-decoration-none {{ $idx === 0 ? 'active' : '' }}" data-slide-index="{{ $idx }}" data-img-src="{{ $slideUrl }}" aria-hidden="{{ $idx === 0 ? 'false' : 'true' }}">
										<img alt="{{ $image->title }} {{ $idx > 0 ? '- Example ' . $idx : '' }}" class="{{ $idx === 0 ? 'previewImage ' : '' }}prompt-card-img rounded-4" @if ($idx === 0) src="{{ $slideUrl }}" @endif style="width: 100%; height: auto; display: block;" />
									</a>
								@endforeach
							</div>

							@if ($slides->count() > 1)
								<!-- Left Navigation Arrow -->
								<button type="button" class="btn prompt-carousel-arrow prompt-carousel-prev" data-action="prev" aria-label="Previous example image" title="Previous image">
									<i class="bi bi-chevron-left"></i>
								</button>

								<!-- Right Navigation Arrow -->
								<button type="button" class="btn prompt-carousel-arrow prompt-carousel-next" data-action="next" aria-label="Next example image" title="Next image">
									<i class="bi bi-chevron-right"></i>
								</button>

								<!-- Subtle Dots Indicators -->
								<div class="prompt-carousel-dots d-flex align-items-center gap-1 position-absolute bottom-0 start-50 translate-middle-x mb-2" style="z-index: 10; pointer-events: none;">
									@foreach ($slides as $idx => $slideUrl)
										<span class="prompt-carousel-dot {{ $idx === 0 ? 'active' : '' }}" data-dot-index="{{ $idx }}"></span>
									@endforeach
								</div>
							@endif
						</div>
					@endif
				</div>

				<!-- 2. Bottom Details Section (Title, Subtext, Author, Share & Copy) PLACED AFTER THE IMAGE -->
				<div class="prompt-card-bottom-info px-2 pb-2 pt-3 position-relative prompt-card-info-bg" style="z-index: 6;">
					<!-- Title -->
					<h3 class="fw-bold mb-2 prompt-card-title text-break h5" style="font-size: 17px; line-height: 1.35; font-family: system-ui, -apple-system, sans-serif; letter-spacing: -0.3px;">
						<a href="{{ url('prompt', $image->slug) }}" class="text-decoration-none prompt-title-link" title="{{ $image->title }}">
							{{ $image->title }}
						</a>
					</h3>

					<!-- Prompt Snippet (Subtext) -->
					<p class="small mb-3 prompt-snippet-text line-clamp-2" style="font-size: 13px; line-height: 1.4;">
						{{ Str::limit($image->prompt ?: $image->description ?: $image->title, 160, '...') }}
					</p>

					<!-- Bottom Action Controls Bar -->
					<div class="d-flex align-items-center justify-content-between gap-2">
						<!-- View Photoshoot / Prompt Link (Left Side) -->
						@if ($image->photoshoot && !empty($image->photoshoot->slug))
						<a href="{{ url('photoshoots/' . $image->photoshoot->slug) }}" class="btn fw-bold text-truncate btn-explore-product" title="{{ $image->photoshoot->title }}">
							View Photoshoot
						</a>
						@else
						<a href="{{ url('prompt', $image->slug) }}" class="btn fw-bold text-truncate btn-explore-product" title="{{ $image->title }}">
							View Prompt
						</a>
						@endif

						<!-- Right Action Buttons (Share Circle + Copy Pill with Icon) -->
						<div class="d-flex align-items-center gap-2 flex-shrink-0">
							<!-- Share Circle Button -->
							<button type="button" class="btn rounded-circle btn-sm shadow-none btn-share-prompt prompt-share-btn d-inline-flex align-items-center justify-content-center" data-url="{{ url('prompt', $image->slug) }}" data-title="{{ $image->title }}" style="width: 36px; height: 36px;" title="Share">
								<i class="bi bi-share-fill" style="font-size: 13px;"></i>
							</button>

							<!-- Copy Pill Button -->
							<button type="button" class="btn text-white rounded-pill btn-sm fw-bold btn-copy-prompt-grid prompt-copy-btn shadow-none d-inline-flex align-items-center justify-content-center" data-id="{{ $image->id }}" title="Copy Prompt">
								<span class="prompt-copy-text">Copy</span>
								<span class="prompt-copy-icon-bg">
									<i class="bi bi-copy"></i>
								</span>
							</button>
						</div>
					</div>
				</div>

			</div>
		</div>
	@endforeach
</div><!-- flex-images -->

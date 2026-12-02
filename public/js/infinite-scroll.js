/**
 * ImagineBuddy Unified Infinite Scroll Controller
 * - Uses IntersectionObserver (with rAF-throttled scroll fallback)
 * - Keeps server-rendered crawlable pagination links in DOM (visually hidden via CSS when active)
 * - Deduplicates appended items by entity ID
 * - Preserves browser URL during scroll by default (optional syncHistory opt-in)
 * - Handles errors cleanly with inline retry + accessible aria-live announcements
 */
(function (window, document) {
  'use strict';

  function parseHtmlFragment(htmlString) {
    var template = document.createElement('template');
    template.innerHTML = String(htmlString || '').trim();
    return template.content;
  }

  function resolveElement(target, root) {
    if (!target) return null;
    if (typeof target === 'string') {
      return (root || document).querySelector(target);
    }
    return target;
  }

  function buildPageUrl(page, pageParam, baseUrl) {
    var url = new URL(baseUrl || window.location.href, window.location.origin);
    var param = pageParam || 'page';
    if (!page || Number(page) <= 1) {
      url.searchParams.delete(param);
    } else {
      url.searchParams.set(param, String(page));
    }
    return url;
  }

  function DefaultController(options) {
    this.opts = Object.assign({
      rootEl: document,
      containerSelector: '#imagesFlex',
      itemSelector: '.item',
      idAttr: 'data-infinite-id',
      paginationSelector: '#linkPagination',
      sentinelSelector: '#infiniteScrollSentinel',
      loaderSelector: '#infiniteScrollLoader',
      errorSelector: '#infiniteScrollError',
      endSelector: '#infiniteScrollEnd',
      statusSelector: '#infiniteScrollStatus',
      loadMoreBtnSelector: '#infiniteScrollLoadMore',
      retryBtnSelector: '#infiniteScrollRetry',
      currentPage: 1,
      hasMore: false,
      nextPage: null,
      pageParam: 'page',
      rootMargin: '500px 0px 500px 0px',
      syncHistory: false,
      buildUrl: null,
      extractPayload: null,
      onBeforeAppend: null,
      onAfterAppend: null
    }, options || {});

    this.state = {
      currentPage: Number(this.opts.currentPage) || 1,
      nextPage: this.opts.nextPage ? Number(this.opts.nextPage) : null,
      hasMore: Boolean(this.opts.hasMore),
      loadedMore: false,
      loading: false,
      failed: false,
      lastSyncedPage: Number(this.opts.currentPage) || 1
    };

    this.seenIds = new Set();
    this.sentinelObserver = null;
    this.pageMarkerObserver = null;
    this.scrollFallbackHandler = null;
    this.rafPending = false;
    this.abortController = null;
    this.destroyed = false;

    this._init();
  }

  DefaultController.prototype._getElements = function () {
    var root = this.opts.rootEl || document;
    return {
      container: resolveElement(this.opts.containerSelector, root),
      pagination: resolveElement(this.opts.paginationSelector, root),
      sentinel: resolveElement(this.opts.sentinelSelector, root),
      loader: resolveElement(this.opts.loaderSelector, root),
      error: resolveElement(this.opts.errorSelector, root),
      end: resolveElement(this.opts.endSelector, root),
      status: resolveElement(this.opts.statusSelector, root),
      loadMoreBtn: resolveElement(this.opts.loadMoreBtnSelector, root),
      retryBtn: resolveElement(this.opts.retryBtnSelector, root)
    };
  };

  DefaultController.prototype._seedSeenIds = function () {
    var els = this._getElements();
    if (!els.container) return;

    var items = els.container.querySelectorAll(this.opts.itemSelector);
    for (var i = 0; i < items.length; i++) {
      var idVal = items[i].getAttribute(this.opts.idAttr);
      if (idVal) {
        this.seenIds.add(idVal);
      }
      if (i === 0 && !items[i].hasAttribute('data-scroll-page')) {
        items[i].setAttribute('data-scroll-page', String(this.state.currentPage));
      }
    }
  };

  DefaultController.prototype._announce = function (message) {
    var els = this._getElements();
    if (els.status) {
      els.status.textContent = message;
    }
  };

  DefaultController.prototype._syncUiState = function () {
    var els = this._getElements();

    if (els.pagination) {
      // Visually hide crawlable numbered pagination links while preserving them in DOM & screen-reader tree
      els.pagination.classList.add('infinite-pagination-sr');
    }

    if (els.loader) {
      els.loader.classList.toggle('d-none', !this.state.loading);
    }

    if (els.error) {
      els.error.classList.toggle('d-none', !this.state.failed);
    }

    if (els.loadMoreBtn) {
      els.loadMoreBtn.classList.toggle('d-none', !this.state.hasMore || this.state.loading || this.state.failed);
      els.loadMoreBtn.disabled = this.state.loading;
    }

    if (els.end) {
      var hasContainerItems = els.container && els.container.querySelectorAll(this.opts.itemSelector).length > 0;
      els.end.classList.toggle('d-none', !this.state.loadedMore || this.state.hasMore || this.state.loading || this.state.failed || !hasContainerItems);
    }
  };

  DefaultController.prototype._bindButtons = function () {
    var self = this;
    var els = this._getElements();

    if (els.loadMoreBtn && !els.loadMoreBtn.dataset.infiniteBound) {
      els.loadMoreBtn.dataset.infiniteBound = '1';
      els.loadMoreBtn.addEventListener('click', function () {
        self.loadNextPage();
      });
    }

    if (els.retryBtn && !els.retryBtn.dataset.infiniteBound) {
      els.retryBtn.dataset.infiniteBound = '1';
      els.retryBtn.addEventListener('click', function () {
        self.state.failed = false;
        self._syncUiState();
        self.loadNextPage();
      });
    }
  };

  DefaultController.prototype._observeSentinel = function () {
    var self = this;
    var els = this._getElements();
    if (!els.sentinel || !this.state.hasMore) return;

    if ('IntersectionObserver' in window) {
      if (this.sentinelObserver) {
        this.sentinelObserver.disconnect();
      }
      this.sentinelObserver = new IntersectionObserver(function (entries) {
        for (var i = 0; i < entries.length; i++) {
          if (entries[i].isIntersecting) {
            self.loadNextPage();
            break;
          }
        }
      }, {
        rootMargin: this.opts.rootMargin
      });
      this.sentinelObserver.observe(els.sentinel);
    } else if (!this.scrollFallbackHandler) {
      this.scrollFallbackHandler = function () {
        if (self.rafPending || self.destroyed) return;
        self.rafPending = true;
        window.requestAnimationFrame(function () {
          self.rafPending = false;
          if (!els.sentinel) return;
          var rect = els.sentinel.getBoundingClientRect();
          if (rect.top <= window.innerHeight + 500) {
            self.loadNextPage();
          }
        });
      };
      window.addEventListener('scroll', this.scrollFallbackHandler, { passive: true });
      window.addEventListener('resize', this.scrollFallbackHandler, { passive: true });
    }
  };

  DefaultController.prototype._observePageMarkers = function () {
    if (!this.opts.syncHistory || !('IntersectionObserver' in window) || !window.history || !window.history.replaceState) {
      return;
    }

    var self = this;
    var els = this._getElements();
    if (!els.container) return;

    if (!this.pageMarkerObserver) {
      this.pageMarkerObserver = new IntersectionObserver(function (entries) {
        for (var i = 0; i < entries.length; i++) {
          if (!entries[i].isIntersecting) continue;
          var pageAttr = Number(entries[i].target.getAttribute('data-scroll-page'));
          if (pageAttr && pageAttr !== self.state.lastSyncedPage) {
            self.state.lastSyncedPage = pageAttr;
            var targetUrl = typeof self.opts.buildUrl === 'function'
              ? self.opts.buildUrl(pageAttr)
              : buildPageUrl(pageAttr, self.opts.pageParam).toString();
            try {
              window.history.replaceState({ infinitePage: pageAttr }, '', targetUrl);
            } catch (e) {
              // Ignore cross-origin history errors
            }
          }
        }
      }, {
        rootMargin: '-15% 0px -65% 0px',
        threshold: 0
      });
    }

    var markers = els.container.querySelectorAll('[data-scroll-page]');
    for (var j = 0; j < markers.length; j++) {
      this.pageMarkerObserver.observe(markers[j]);
    }
  };

  DefaultController.prototype._init = function () {
    this._seedSeenIds();
    this._bindButtons();
    this._syncUiState();
    this._observeSentinel();
    this._observePageMarkers();

    // Trigger initial check if sentinel is already visible on tall viewports
    if (this.state.hasMore) {
      var els = this._getElements();
      if (els.sentinel) {
        var rect = els.sentinel.getBoundingClientRect();
        if (rect.top <= window.innerHeight + 500) {
          this.loadNextPage();
        }
      }
    }
  };

  DefaultController.prototype._normalizePayload = function (rawData, requestedPage) {
    if (typeof this.opts.extractPayload === 'function') {
      return this.opts.extractPayload(rawData, requestedPage);
    }

    if (rawData && typeof rawData === 'object') {
      return {
        html: rawData.items_html || rawData.html || '',
        hasMore: typeof rawData.hasMore !== 'undefined' ? Boolean(rawData.hasMore) : Boolean(rawData.has_more),
        nextPage: rawData.nextPage || rawData.next_page || null
      };
    }

    var htmlStr = typeof rawData === 'string' ? rawData : '';
    var fragment = parseHtmlFragment(htmlStr);
    var hasNext = Boolean(
      fragment.querySelector('#linkPagination .pagination .next, #linkPagination .pagination [rel="next"], .pagination [rel="next"]')
    );

    return {
      html: htmlStr,
      hasMore: hasNext,
      nextPage: hasNext ? (requestedPage + 1) : null
    };
  };

  DefaultController.prototype.loadNextPage = function () {
    if (this.destroyed || this.state.loading || !this.state.hasMore || !this.state.nextPage) {
      return;
    }

    var els = this._getElements();
    if (!els.container) return;

    var requestedPage = Number(this.state.nextPage);
    this.state.loading = true;
    this.state.failed = false;
    this._syncUiState();
    this._announce('Loading page ' + requestedPage + '...');

    var requestUrl = typeof this.opts.buildUrl === 'function'
      ? this.opts.buildUrl(requestedPage)
      : buildPageUrl(requestedPage, this.opts.pageParam).toString();

    if (this.abortController) {
      this.abortController.abort();
    }
    this.abortController = 'AbortController' in window ? new AbortController() : null;

    var self = this;
    fetch(requestUrl, {
      method: 'GET',
      signal: this.abortController ? this.abortController.signal : undefined,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json, text/html;q=0.9'
      }
    })
      .then(function (response) {
        if (!response.ok) {
          throw new Error('HTTP ' + response.status);
        }
        var contentType = response.headers.get('content-type') || '';
        if (contentType.indexOf('application/json') !== -1) {
          return response.json();
        }
        return response.text();
      })
      .then(function (rawData) {
        if (self.destroyed) return;
        self.state.loadedMore = true;

        var payload = self._normalizePayload(rawData, requestedPage);
        var fragment = parseHtmlFragment(payload.html);
        var candidates = fragment.querySelectorAll(self.opts.itemSelector);
        var appended = [];

        if (candidates.length === 0 && fragment.children.length > 0 && self.opts.itemSelector === '> *') {
          candidates = fragment.children;
        }

        if (typeof self.opts.onBeforeAppend === 'function') {
          self.opts.onBeforeAppend(candidates, payload);
        }

        for (var i = 0; i < candidates.length; i++) {
          var node = candidates[i];
          var itemId = node.getAttribute(self.opts.idAttr);
          if (itemId && self.seenIds.has(itemId)) {
            continue;
          }
          if (itemId) {
            self.seenIds.add(itemId);
          }
          if (appended.length === 0) {
            node.setAttribute('data-scroll-page', String(requestedPage));
          }
          els.container.appendChild(node);
          appended.push(node);
        }

        self.state.currentPage = requestedPage;
        if (appended.length > 0) {
          self.state.hasMore = Boolean(payload.hasMore);
          self.state.nextPage = self.state.hasMore ? (payload.nextPage || (requestedPage + 1)) : null;
          self._announce('Loaded ' + appended.length + ' more items.');
        } else {
          self.state.hasMore = false;
          self.state.nextPage = null;
          self._announce('All items loaded.');
        }

        self.state.loading = false;
        self._syncUiState();
        self._observePageMarkers();

        // Refresh GLightbox & Bootstrap tooltips cleanly if present
        if (window.globalLightbox && typeof window.globalLightbox.reload === 'function') {
          window.globalLightbox.reload();
        }
        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.tooltip) {
          window.jQuery(appended).find('[data-bs-toggle="tooltip"], [data-toggle="tooltip"]').tooltip();
        }

        if (typeof self.opts.onAfterAppend === 'function') {
          self.opts.onAfterAppend(appended, payload);
        }

        if (!self.state.hasMore) {
          self._disconnectLoadTrigger();
        } else if (els.sentinel) {
          var rect = els.sentinel.getBoundingClientRect();
          if (rect.top <= window.innerHeight + 450) {
            setTimeout(function () {
              self.loadNextPage();
            }, 80);
          }
        }
      })
      .catch(function (err) {
        if (err && err.name === 'AbortError') return;
        self.state.loading = false;
        self.state.failed = true;
        self._syncUiState();
        self._announce('Could not load more content. Use Try Again to retry.');
      });
  };

  DefaultController.prototype._disconnectLoadTrigger = function () {
    if (this.sentinelObserver) {
      this.sentinelObserver.disconnect();
      this.sentinelObserver = null;
    }
    if (this.scrollFallbackHandler) {
      window.removeEventListener('scroll', this.scrollFallbackHandler);
      window.removeEventListener('resize', this.scrollFallbackHandler);
      this.scrollFallbackHandler = null;
    }
  };

  DefaultController.prototype.reset = function (nextConfig) {
    if (this.abortController) {
      this.abortController.abort();
    }
    this.seenIds.clear();
    this.state.currentPage = Number(nextConfig.currentPage) || 1;
    this.state.nextPage = nextConfig.nextPage ? Number(nextConfig.nextPage) : null;
    this.state.hasMore = Boolean(nextConfig.hasMore);
    this.state.loading = false;
    this.state.failed = false;
    this.state.lastSyncedPage = this.state.currentPage;

    this._seedSeenIds();
    this._syncUiState();
    this._observeSentinel();
    this._observePageMarkers();
  };

  DefaultController.prototype.destroy = function () {
    this.destroyed = true;
    if (this.abortController) {
      this.abortController.abort();
    }
    this._disconnectLoadTrigger();
    if (this.pageMarkerObserver) {
      this.pageMarkerObserver.disconnect();
      this.pageMarkerObserver = null;
    }
  };

  window.ImagineInfiniteScroll = {
    create: function (options) {
      return new DefaultController(options);
    },
    buildPageUrl: buildPageUrl
  };
})(window, document);

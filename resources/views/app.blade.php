<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, interactive-widget=overlays-content" />
    <meta name="theme-color" content="#059669" />
    <meta name="mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Budget Choice" />
    <title>Budget Choice Bd - Business Hub (Live Sync v1.0.1)</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('icon.svg') }}" />
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}" />
    <style id="mobile-keyboard-overlay-styles">
      :root {
        --app-height: 100svh;
        --kb-height: 0px;
        --kb-layout-offset: 0px;
      }
      @supports not (height: 100svh) {
        :root {
          --app-height: 100vh;
        }
      }
      @media (max-width: 767.98px) {
        html,
        body {
          position: fixed !important;
          top: 0 !important;
          left: 0 !important;
          right: 0 !important;
          width: 100% !important;
          height: var(--app-height) !important;
          min-height: var(--app-height) !important;
          max-height: var(--app-height) !important;
          overflow: hidden !important;
          overscroll-behavior: none !important;
        }
        #root {
          position: fixed !important;
          top: 0 !important;
          left: 0 !important;
          right: 0 !important;
          width: 100% !important;
          height: var(--app-height) !important;
          max-height: var(--app-height) !important;
          overflow: hidden !important;
        }
        #root > .h-screen {
          height: var(--app-height) !important;
          min-height: var(--app-height) !important;
          max-height: var(--app-height) !important;
        }
        #root > .min-h-screen {
          height: var(--app-height) !important;
          min-height: var(--app-height) !important;
          max-height: var(--app-height) !important;
          overflow-y: auto !important;
        }
        /* Keep bottom nav and floating action buttons behind the keyboard instead of riding on top of it */
        html.kb-open nav.fixed.bottom-0,
        html.kb-open button.fixed.bottom-20,
        html.kb-open #pathao-sync-btn,
        html.kb-open #pwa-install-banner {
          transform: translate3d(0, var(--kb-layout-offset, 0px), 0) !important;
          transition: none !important;
        }
        /* Anchor modal backdrops and viewport-relative containers to full screen height */
        .fixed.inset-0 {
          top: 0 !important;
          bottom: auto !important;
          height: var(--app-height) !important;
        }
        .h-\[100dvh\] {
          height: var(--app-height) !important;
        }
        .max-h-screen {
          max-height: var(--app-height) !important;
        }
        .max-h-\[92vh\] {
          max-height: calc(var(--app-height) * 0.92) !important;
        }
        .max-h-\[90vh\] {
          max-height: calc(var(--app-height) * 0.90) !important;
        }
        .max-h-\[85vh\] {
          max-height: calc(var(--app-height) * 0.85) !important;
        }
        /* Allow inner scroll containers to scroll lower fields above the overlaid keyboard without moving the site */
        html.kb-open main.overflow-y-auto {
          padding-bottom: calc(max(var(--kb-height, 0px), env(keyboard-inset-height, 0px)) + 6rem) !important;
        }
        html.kb-open .fixed.inset-0 .overflow-y-auto {
          padding-bottom: calc(max(var(--kb-height, 0px), env(keyboard-inset-height, 0px)) + 2rem) !important;
        }
        html.kb-open #root > .min-h-screen {
          padding-bottom: calc(max(var(--kb-height, 0px), env(keyboard-inset-height, 0px)) + 2rem) !important;
        }
        /* Keep floating AI Chat box usable when actively typing inside it */
        html.kb-open div.fixed.bottom-20:focus-within {
          bottom: auto !important;
          top: 0.75rem !important;
          height: calc(var(--app-height) - max(var(--kb-height, 0px), env(keyboard-inset-height, 0px)) - 1.5rem) !important;
          max-height: calc(var(--app-height) - max(var(--kb-height, 0px), env(keyboard-inset-height, 0px)) - 1.5rem) !important;
        }
      }
    </style>
    <script>
      window.__deferredPwaPrompt = null;
      window.addEventListener('beforeinstallprompt', function(e) {
        e.preventDefault();
        window.__deferredPwaPrompt = e;
        window.dispatchEvent(new Event('pwa-install-ready'));
      });

      (function() {
        var docEl = document.documentElement;

        // 1. Instruct Chromium browsers to overlay the virtual keyboard on top of the website
        if ('virtualKeyboard' in navigator) {
          try {
            navigator.virtualKeyboard.overlaysContent = true;
          } catch (e) {}
        }

        // Register PWA service worker so Chrome allows 1-click app installation
        if ('serviceWorker' in navigator) {
          window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js', { scope: '/' }).then(function(reg) {
              reg.update();
            }).catch(function() {});
          });
        }

        var appHeight = window.innerHeight || docEl.clientHeight || 0;
        var lastWidth = window.innerWidth || docEl.clientWidth || 0;
        if (appHeight > 0) {
          docEl.style.setProperty('--app-height', appHeight + 'px');
        }

        function isEditable(el) {
          if (!el || el === document.body || el === docEl) return false;
          var tag = (el.tagName || '').toUpperCase();
          if (tag === 'TEXTAREA' || tag === 'SELECT') return true;
          if (tag === 'INPUT') {
            var type = (el.type || 'text').toLowerCase();
            return type !== 'button' && type !== 'submit' && type !== 'reset' && type !== 'checkbox' && type !== 'radio' && type !== 'file' && type !== 'range' && type !== 'color';
          }
          return el.isContentEditable === true;
        }

        function resetRootScroll() {
          if (window.innerWidth >= 768) return;
          if (window.scrollY !== 0 || window.scrollX !== 0) {
            window.scrollTo(0, 0);
          }
          if (docEl.scrollTop !== 0) docEl.scrollTop = 0;
          if (document.body && document.body.scrollTop !== 0) document.body.scrollTop = 0;
        }

        function unlockModals() {
          var locked = document.querySelectorAll('[data-kb-modal-locked="true"]');
          locked.forEach(function(overlay) {
            overlay.removeAttribute('data-kb-modal-locked');
            overlay.style.alignItems = '';
            var card = overlay.firstElementChild;
            if (card) {
              card.style.marginTop = '';
              card.style.marginBottom = '';
            }
          });
        }

        function findInnerScroller(el) {
          var cur = el ? el.parentElement : null;
          while (cur && cur !== document.body && cur !== docEl) {
            var style = window.getComputedStyle(cur);
            var oy = style.overflowY;
            if (oy === 'auto' || oy === 'scroll' || oy === 'overlay') {
              return cur;
            }
            cur = cur.parentElement;
          }
          return null;
        }

        function ensureInputVisibleAboveKeyboard(kbHeight) {
          if (window.innerWidth >= 768 || kbHeight <= 100) return;
          var active = document.activeElement;
          if (!isEditable(active)) return;

          // Floating chat widget handles itself via CSS :focus-within
          if (active.closest('div.fixed.bottom-20')) return;

          // If inside a centered modal overlay without inner scroll container, lock its exact current top
          // before adding bottom scroll margin so the modal does not jump by even 1px when keyboard opens
          var modalOverlay = active.closest('.fixed.inset-0.overflow-y-auto');
          if (modalOverlay && modalOverlay.firstElementChild) {
            var card = modalOverlay.firstElementChild;
            if (modalOverlay.getAttribute('data-kb-modal-locked') !== 'true') {
              var cardRect = card.getBoundingClientRect();
              var overlayRect = modalOverlay.getBoundingClientRect();
              var padTop = parseFloat(window.getComputedStyle(modalOverlay).paddingTop) || 0;
              var lockedTop = Math.max(0, (cardRect.top - overlayRect.top) + modalOverlay.scrollTop - padTop);
              modalOverlay.setAttribute('data-kb-modal-locked', 'true');
              modalOverlay.style.alignItems = 'flex-start';
              card.style.marginTop = lockedTop + 'px';
            }
            card.style.marginBottom = (kbHeight + 32) + 'px';
          }

          var visibleBottom = appHeight - kbHeight;
          var rect = active.getBoundingClientRect();
          if (rect.bottom > visibleBottom - 16) {
            var scroller = findInnerScroller(active);
            if (scroller) {
              var delta = rect.bottom - (visibleBottom - 24);
              scroller.scrollTop += delta;
            }
          }
        }

        function syncViewportState() {
          var curWidth = window.innerWidth || docEl.clientWidth || 0;
          var curHeight = window.innerHeight || docEl.clientHeight || 0;

          if (curWidth >= 768) {
            appHeight = curHeight;
            lastWidth = curWidth;
            docEl.style.setProperty('--app-height', appHeight + 'px');
            docEl.style.setProperty('--kb-height', '0px');
            docEl.style.setProperty('--kb-layout-offset', '0px');
            docEl.classList.remove('kb-open');
            unlockModals();
            return;
          }

          var widthChanged = Math.abs(curWidth - lastWidth) > 40;
          if (widthChanged) {
            lastWidth = curWidth;
            appHeight = curHeight;
          }

          var vkHeight = 0;
          if ('virtualKeyboard' in navigator && navigator.virtualKeyboard.boundingRect) {
            vkHeight = navigator.virtualKeyboard.boundingRect.height || 0;
          }
          var vvHeight = window.visualViewport ? window.visualViewport.height : curHeight;
          var activeEditable = isEditable(document.activeElement);

          // Update baseline full screen height ONLY when keyboard is not shrinking the viewport
          if (!widthChanged && vkHeight < 50) {
            if (curHeight > appHeight) {
              appHeight = curHeight;
            } else if (!activeEditable && (appHeight - curHeight) < 100 && (appHeight - vvHeight) < 100) {
              appHeight = curHeight;
            }
          }

          var layoutShrink = Math.max(0, appHeight - curHeight);
          var visualShrink = Math.max(0, appHeight - vvHeight);
          var kbHeight = Math.round(Math.max(vkHeight, visualShrink, layoutShrink));
          var isKbOpen = kbHeight > 100;

          docEl.style.setProperty('--app-height', appHeight + 'px');
          docEl.style.setProperty('--kb-height', (isKbOpen ? kbHeight : 0) + 'px');
          docEl.style.setProperty('--kb-layout-offset', (isKbOpen ? layoutShrink : 0) + 'px');

          if (isKbOpen) {
            docEl.classList.add('kb-open');
            resetRootScroll();
            ensureInputVisibleAboveKeyboard(kbHeight);
          } else {
            docEl.classList.remove('kb-open');
            unlockModals();
            resetRootScroll();
          }
        }

        window.addEventListener('resize', syncViewportState, { passive: true });
        window.addEventListener('scroll', resetRootScroll, { passive: true });
        window.addEventListener('orientationchange', function() {
          setTimeout(function() {
            lastWidth = 0;
            syncViewportState();
          }, 200);
        }, { passive: true });

        if (window.visualViewport) {
          window.visualViewport.addEventListener('resize', syncViewportState, { passive: true });
          window.visualViewport.addEventListener('scroll', resetRootScroll, { passive: true });
        }

        if ('virtualKeyboard' in navigator) {
          try {
            navigator.virtualKeyboard.addEventListener('geometrychange', syncViewportState);
          } catch (e) {}
        }

        document.addEventListener('focusin', function(e) {
          if (isEditable(e.target)) {
            resetRootScroll();
            syncViewportState();
            setTimeout(syncViewportState, 120);
            setTimeout(syncViewportState, 300);
          }
        }, true);

        document.addEventListener('focusout', function() {
          setTimeout(syncViewportState, 100);
        }, true);
      })();
    </script>
    <script>
      (function() {
        var originalFetch = window.fetch;
        window.fetch = function(input, init) {
          init = init || {};
          init.headers = init.headers || {};
          try {
            var token = localStorage.getItem('biz_cpanel_auth_token');
            if (token) {
              if (typeof Headers !== 'undefined' && init.headers instanceof Headers) {
                if (!init.headers.has('X-Auth-Token')) init.headers.set('X-Auth-Token', token);
                if (!init.headers.has('Authorization')) init.headers.set('Authorization', 'Bearer ' + token);
              } else {
                if (!init.headers['X-Auth-Token']) init.headers['X-Auth-Token'] = token;
                if (!init.headers['Authorization']) init.headers['Authorization'] = 'Bearer ' + token;
              }
            }
          } catch (e) {}
          return originalFetch.call(this, input, init);
        };
      })();
    </script>
    @php
      $cssFiles = glob(public_path('assets/index-*.css')) ?: [];
      $jsFiles = glob(public_path('assets/index-*.js')) ?: [];

      // Clean up stale older bundles if present on server
      foreach ($jsFiles as $f) {
        if (basename($f) !== 'index-Drto1qk2.js' && file_exists($f)) {
          @unlink($f);
        }
      }
      foreach ($cssFiles as $f) {
        if (basename($f) !== 'index-BP-z-Fws.css' && file_exists($f)) {
          @unlink($f);
        }
      }
      $activeCss = file_exists(public_path('assets/index-BP-z-Fws.css')) ? 'index-BP-z-Fws.css' : (basename($cssFiles[0] ?? ''));
      $activeJs = file_exists(public_path('assets/index-Drto1qk2.js')) ? 'index-Drto1qk2.js' : (basename($jsFiles[0] ?? ''));
      $cssVer = $activeCss && file_exists(public_path('assets/' . $activeCss)) ? filemtime(public_path('assets/' . $activeCss)) : time();
      $jsVer = $activeJs && file_exists(public_path('assets/' . $activeJs)) ? filemtime(public_path('assets/' . $activeJs)) : time();
    @endphp
    @if ($activeCss)
      <link rel="stylesheet" href="{{ asset('assets/' . $activeCss) }}?v={{ $cssVer }}" />
    @endif
  </head>
  <body class="bg-neutral-50 text-neutral-900 antialiased">
    <div id="root"></div>
    @if ($activeJs)
      <script type="module" src="{{ asset('assets/' . $activeJs) }}?v={{ $jsVer }}"></script>
    @endif

    <!-- Live Multi-Courier Fraud Network Checker Integration -->
    <script>
      (function() {
        // Auto-fix any cached parcel status in localStorage to match React UI tabs
        try {
          var rawParcels = localStorage.getItem('biz_v5_clean_parcels');
          if (rawParcels && (rawParcels.indexOf('"Delivered"') !== -1 || rawParcels.indexOf('"Returned"') !== -1 || rawParcels.indexOf('"In Transit"') !== -1 || rawParcels.indexOf('"Cancelled"') !== -1 || rawParcels.indexOf('"Pending"') !== -1)) {
            var parsed = JSON.parse(rawParcels);
            if (Array.isArray(parsed)) {
              var modified = false;
              parsed.forEach(function(p) {
                if (p && p.status) {
                  var s = ('' + p.status).toLowerCase();
                  var mapped = p.status;
                  if (s.indexOf('deliver') !== -1 && s.indexOf('hub') === -1) mapped = 'delivered';
                  else if (s.indexOf('return') !== -1) mapped = 'returned';
                  else if (s.indexOf('cancel') !== -1) mapped = 'cancelled';
                  else if (s.indexOf('transit') !== -1 || s.indexOf('hub') !== -1 || s.indexOf('shipped') !== -1) mapped = 'in_transit';
                  else if (s.indexOf('out for delivery') !== -1) mapped = 'out_for_delivery';
                  else if (s.indexOf('pickup') !== -1 || s === 'pending') mapped = 'pending_pickup';

                  if (mapped !== p.status) {
                    p.status = mapped;
                    modified = true;
                  }
                }
              });
              if (modified) {
                localStorage.setItem('biz_v5_clean_parcels', JSON.stringify(parsed));
                window.location.reload();
                return;
              }
            }
          }
        } catch (e) {}

        var lastCheckedPhone = '';
        var checkTimeout = null;

        function cleanPhone(p) {
          if (!p) return '';
          var s = ('' + p).replace(/[^0-9]/g, '');
          if (s.indexOf('880') === 0) s = s.substring(2);
          else if (s.indexOf('88') === 0) s = s.substring(2);
          return s;
        }

        function renderFraudBox(container, data, loading, error) {
          var box = document.getElementById('bd-courier-fraud-box');
          if (!box) {
            box = document.createElement('div');
            box.id = 'bd-courier-fraud-box';
            box.className = 'mt-3 mb-3';
            container.parentNode.insertBefore(box, container.nextSibling);
          }

          if (loading) {
            box.innerHTML = '<div class="p-3.5 bg-neutral-50 rounded-xl border border-neutral-200 text-neutral-600 text-xs flex items-center gap-3 animate-pulse">' +
              '<div class="w-4 h-4 border-2 border-emerald-600 border-t-transparent rounded-full animate-spin shrink-0"></div>' +
              '<div><span class="font-bold text-neutral-800">বাংলাদেশ কুরিয়ার ফ্রড নেটওয়ার্ক সার্চ হচ্ছে...</span><p class="text-[10px] text-neutral-400 mt-0.5">Pathao, Steadfast, RedX, Paperfly, Carrybee থেকে রেকর্ড সংগ্রহ করা হচ্ছে</p></div>' +
              '</div>';
            return;
          }

          if (error) {
            box.innerHTML = '<div class="p-3 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs">' + error + '</div>';
            return;
          }

          if (!data || !data.success) {
            box.innerHTML = '';
            return;
          }

          var agg = data.aggregate || {};
          var risk = data.risk || {};
          var couriers = data.couriers || {};
          var pathao = couriers.pathao || {};
          var steadfast = couriers.steadfast || {};

          var riskBg = risk.color === 'rose' ? 'bg-rose-50 border-rose-300 text-rose-900' :
                       risk.color === 'amber' ? 'bg-amber-50 border-amber-300 text-amber-900' :
                       risk.color === 'blue' ? 'bg-blue-50 border-blue-200 text-blue-900' :
                       'bg-emerald-50 border-emerald-300 text-emerald-900';

          var rateColor = (agg.success_ratio || 0) < 60 ? 'text-rose-600' :
                          (agg.success_ratio || 0) < 80 ? 'text-amber-600' : 'text-emerald-600';

          var html = '<div class="p-4 rounded-xl border shadow-xs space-y-3 ' + riskBg + '">' +
            '<div class="flex items-center justify-between">' +
              '<div class="flex items-center gap-2">' +
                '<span class="text-base">🛡️</span>' +
                '<div>' +
                  '<div class="text-xs font-bold leading-tight uppercase tracking-wider">BD Courier Fraud Network Report</div>' +
                  '<div class="text-[11px] font-bold mt-0.5">' + (risk.title || 'কুরিয়ার রিপোর্ট') + '</div>' +
                '</div>' +
              '</div>' +
              '<span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full border ' + (risk.badge || 'bg-neutral-100 text-neutral-800') + '">' +
                (risk.level === 'safe' ? 'Verified Safe' : risk.level === 'high' ? 'High Risk' : risk.level === 'medium' ? 'Moderate' : 'New') +
              '</span>' +
            '</div>' +

            '<div class="grid grid-cols-3 gap-2 text-center text-xs">' +
              '<div class="bg-white/90 p-2 rounded-lg border border-neutral-200/80 shadow-2xs">' +
                '<div class="text-[10px] text-neutral-500 font-bold uppercase">মোট ডেলিভারি</div>' +
                '<div class="text-sm font-bold font-mono text-neutral-900 mt-0.5">' + (agg.total_deliveries || 0) + ' টি</div>' +
              '</div>' +
              '<div class="bg-white/90 p-2 rounded-lg border border-neutral-200/80 shadow-2xs">' +
                '<div class="text-[10px] text-neutral-500 font-bold uppercase">সফল ডেলিভারি</div>' +
                '<div class="text-sm font-bold font-mono ' + rateColor + ' mt-0.5">' + (agg.success_ratio || 0) + '%</div>' +
              '</div>' +
              '<div class="bg-white/90 p-2 rounded-lg border border-neutral-200/80 shadow-2xs">' +
                '<div class="text-[10px] text-neutral-500 font-bold uppercase">রিটার্ন / বাতিল</div>' +
                '<div class="text-sm font-bold font-mono ' + ((agg.cancel_ratio || 0) > 20 ? 'text-rose-600' : 'text-neutral-700') + ' mt-0.5">' + (agg.cancel_ratio || 0) + '%</div>' +
              '</div>' +
            '</div>' +

            '<div class="space-y-1.5 pt-1 border-t border-neutral-200/60 text-xs">' +
              '<div class="text-[10px] font-bold text-neutral-600 uppercase tracking-wider">কুরিয়ারভিত্তিক রেকর্ড:</div>' +
              '<div class="flex flex-wrap gap-1.5">' +
                (pathao.total !== undefined ?
                  '<div class="bg-white/90 px-2 py-1 rounded-md border border-neutral-200 text-[11px] flex items-center gap-1.5 font-medium">' +
                    '<span class="w-2 h-2 rounded-full bg-emerald-500"></span>' +
                    '<strong>Pathao:</strong> ' + pathao.success + ' ডেলিভার্ড, ' + pathao.cancel + ' রিটার্ন (' + pathao.success_ratio + '%)' +
                  '</div>' : '') +
                (steadfast.success !== undefined ?
                  '<div class="bg-white/90 px-2 py-1 rounded-md border border-neutral-200 text-[11px] flex items-center gap-1.5 font-medium">' +
                    '<span class="w-2 h-2 rounded-full bg-blue-500"></span>' +
                    '<strong>Steadfast:</strong> ' + steadfast.success + ' ডেলিভার্ড, ' + (steadfast.cancel || 0) + ' রিটার্ন' +
                  '</div>' : '') +
              '</div>' +
            '</div>' +

            '<div class="p-2.5 bg-white/90 rounded-lg border border-neutral-200 text-[11px] leading-relaxed text-neutral-800">' +
              '💡 <strong>পরামর্শ:</strong> ' + (risk.recommendation || '') +
            '</div>' +
          '</div>';

          box.innerHTML = html;
        }

        function handlePhoneChange(input) {
          var raw = input.value || '';
          var phone = cleanPhone(raw);
          if (phone.length === 11 && /^01[3-9]\d{8}$/.test(phone)) {
            if (phone === lastCheckedPhone) return;
            lastCheckedPhone = phone;
            if (checkTimeout) clearTimeout(checkTimeout);
            checkTimeout = setTimeout(function() {
              var inputParent = input.closest('div.relative') ? input.closest('div.relative').parentNode : input.parentNode;
              renderFraudBox(inputParent, null, true, null);
              fetch('/api/fraud-check?phone=' + encodeURIComponent(phone))
                .then(function(res) { return res.json(); })
                .then(function(data) {
                  renderFraudBox(inputParent, data, false, null);
                })
                .catch(function() {
                  renderFraudBox(inputParent, null, false, 'কুরিয়ার সার্ভার থেকে তথ্য পাওয়া যায়নি।');
                });
            }, 300);
          } else {
            lastCheckedPhone = '';
            var box = document.getElementById('bd-courier-fraud-box');
            if (box) box.innerHTML = '';
          }
        }

        function scanForModal() {
          var inputs = document.querySelectorAll('input[type="tel"][placeholder="01XXXXXXXXX"]');
          inputs.forEach(function(input) {
            if (!input.dataset.fraudHooked) {
              input.dataset.fraudHooked = 'true';
              input.addEventListener('input', function() { handlePhoneChange(input); });
              input.addEventListener('paste', function() { setTimeout(function() { handlePhoneChange(input); }, 50); });
              if (input.value) {
                handlePhoneChange(input);
              }
            }
          });
        }

        function scanForCourierSync() {
          // Check if we are viewing the Courier page
          var isCourierPage = document.querySelector('button[type="button"]') && (
            document.body.innerText.indexOf('Courier Integration') !== -1 ||
            document.body.innerText.indexOf('Pathao Courier') !== -1 ||
            document.body.innerText.indexOf('Dispatch New Parcel') !== -1 ||
            window.location.hash.indexOf('courier') !== -1
          );

          var existingBtn = document.getElementById('pathao-sync-btn');
          if (!isCourierPage) {
            if (existingBtn) existingBtn.remove();
            return;
          }

          if (existingBtn) return;

          // Find suitable toolbar or header container
          var targetContainer = document.querySelector('header') || document.querySelector('nav') || document.body;
          var floatBar = document.createElement('div');
          floatBar.id = 'pathao-sync-btn';
          floatBar.className = 'fixed bottom-5 right-5 z-40 flex items-center gap-2 bg-neutral-900/90 hover:bg-neutral-900 backdrop-blur text-white px-4 py-2.5 rounded-2xl shadow-xl border border-neutral-700/60 cursor-pointer transition-all duration-200 select-none';
          floatBar.innerHTML = '<span id="pathao-sync-icon" class="text-base">🔄</span>' +
            '<div class="text-left">' +
              '<div class="text-[11px] font-bold tracking-tight">Sync Pathao Orders</div>' +
              '<div id="pathao-sync-sub" class="text-[9px] text-neutral-400">পাঠাও থেকে কাস্টমার লিস্ট আনুন</div>' +
            '</div>';

          floatBar.addEventListener('click', function() {
            var icon = document.getElementById('pathao-sync-icon');
            var sub = document.getElementById('pathao-sync-sub');
            if (floatBar.dataset.loading === 'true') return;
            floatBar.dataset.loading = 'true';
            if (icon) icon.className = 'text-base inline-block animate-spin';
            if (sub) sub.innerText = 'অর্ডার লোড হচ্ছে...';

            fetch('/api/courier/pathao/import-parcels', { method: 'POST' })
              .then(function(res) { return res.json(); })
              .then(function(data) {
                if (data.success) {
                  try {
                    localStorage.removeItem('biz_v5_clean_parcels');
                  } catch (e) {}
                  if (icon) icon.className = 'text-base text-emerald-400';
                  if (sub) sub.innerHTML = '<span class="text-emerald-400 font-bold">' + data.total_synced + 'টি অর্ডার সিঙ্ক হয়েছে! রিফ্রেশ হচ্ছে...</span>';
                  setTimeout(function() {
                    window.location.reload();
                  }, 800);
                } else {
                  alert(data.error || 'Pathao sync failed');
                  if (icon) icon.className = 'text-base';
                  if (sub) sub.innerText = 'আবার চেষ্টা করুন';
                  floatBar.dataset.loading = 'false';
                }
              })
              .catch(function(err) {
                alert('কুরিয়ার সার্ভারের সাথে সংযোগ ব্যর্থ হয়েছে।');
                if (icon) icon.className = 'text-base';
                if (sub) sub.innerText = 'ত্রুটি হয়েছে';
                floatBar.dataset.loading = 'false';
              });
          });

          document.body.appendChild(floatBar);
        }

        // --- Chrome / Mobile 1-Click PWA App Install System ---
        var pwaInstalledFlag = false;

        function isRunningStandalone() {
          if (pwaInstalledFlag) return true;
          try {
            if (window.navigator.standalone === true) return true;
            if (window.matchMedia && (
              window.matchMedia('(display-mode: standalone)').matches ||
              window.matchMedia('(display-mode: window-controls-overlay)').matches
            )) {
              return true;
            }
          } catch (e) {}
          return false;
        }

        function removeAllPwaInstallUi() {
          ['pwa-mobile-install-btn', 'pwa-desktop-install-btn', 'pwa-login-install-btn', 'pwa-install-banner', 'pwa-guide-modal'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.remove();
          });
        }

        function showPwaGuideModal() {
          if (document.getElementById('pwa-guide-modal')) return;
          var modal = document.createElement('div');
          modal.id = 'pwa-guide-modal';
          modal.className = 'fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4';
          modal.innerHTML =
            '<div class="bg-white rounded-2xl max-w-sm w-full p-5 shadow-2xl border border-neutral-200 space-y-3.5 text-neutral-900">' +
              '<div class="flex items-center justify-between">' +
                '<div class="flex items-center gap-2.5">' +
                  '<img src="/pwa-192x192.png" alt="App Icon" class="w-10 h-10 rounded-xl shadow-xs border border-neutral-200" />' +
                  '<div>' +
                    '<div class="font-bold text-sm text-neutral-900">Budget Choice App ইনস্টল</div>' +
                    '<div class="text-[11px] text-emerald-600 font-semibold">মোবাইল বা পিসিতে অ্যাপ হিসেবে ব্যবহার করুন</div>' +
                  '</div>' +
                '</div>' +
                '<button type="button" id="pwa-guide-close" class="w-7 h-7 rounded-full bg-neutral-100 hover:bg-neutral-200 flex items-center justify-center text-neutral-600 text-xs cursor-pointer">✕</button>' +
              '</div>' +
              '<div class="space-y-2.5 text-xs text-neutral-700 leading-relaxed">' +
                '<div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200">' +
                  '<div class="font-bold text-emerald-900 mb-1">📱 Android / Google Chrome থেকে:</div>' +
                  '<p>Chrome ব্রাউজারের উপরের ডান কোণায় <strong>⋮ (Three Dots)</strong> মেনুতে ক্লিক করে <strong>"Install app"</strong> অথবা <strong>"Add to Home screen"</strong> সিলেক্ট করুন।</p>' +
                '</div>' +
                '<div class="p-3 rounded-xl bg-neutral-50 border border-neutral-200">' +
                  '<div class="font-bold text-neutral-800 mb-1">💻 কম্পিউটার Chrome থেকে:</div>' +
                  '<p>অ্যাড্রেস বারের ডান পাশে থাকা <strong>Install (📥)</strong> আইকনে অথবা <strong>⋮ → Cast, save, and share → Install page as app</strong>-এ ক্লিক করুন।</p>' +
                '</div>' +
                '<div class="p-3 rounded-xl bg-neutral-50 border border-neutral-200">' +
                  '<div class="font-bold text-neutral-800 mb-1">🍏 iPhone (Safari) থেকে:</div>' +
                  '<p>নিচের <strong>Share (⬆️)</strong> বাটনে ট্যাপ করে <strong>"Add to Home Screen"</strong> সিলেক্ট করুন।</p>' +
                '</div>' +
              '</div>' +
              '<button type="button" id="pwa-guide-ok" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs cursor-pointer transition">বুঝেছি</button>' +
            '</div>';

          document.body.appendChild(modal);
          modal.addEventListener('click', function(e) {
            if (e.target === modal || e.target.id === 'pwa-guide-close' || e.target.id === 'pwa-guide-ok') {
              modal.remove();
            }
          });
        }

        function triggerPwaInstall() {
          var promptEvent = window.__deferredPwaPrompt;
          if (promptEvent) {
            try {
              promptEvent.prompt();
              promptEvent.userChoice.then(function(choice) {
                window.__deferredPwaPrompt = null;
                if (choice && choice.outcome === 'accepted') {
                  pwaInstalledFlag = true;
                  removeAllPwaInstallUi();
                } else {
                  var banner = document.getElementById('pwa-install-banner');
                  if (banner) banner.remove();
                }
              }).catch(function() {
                window.__deferredPwaPrompt = null;
              });
              return;
            } catch (e) {
              window.__deferredPwaPrompt = null;
            }
          }
          showPwaGuideModal();
        }

        var dlSvg = '<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15V3"/><path d="m7 10 5 5 5-5"/><path d="M20 21H4"/></svg>';

        function scanForPwaInstall() {
          if (isRunningStandalone()) {
            removeAllPwaInstallUi();
            return;
          }

          // 1. Mobile top header Install button
          var mobileSettingsBtn = document.querySelector('button[aria-label="Open settings"]');
          if (mobileSettingsBtn && mobileSettingsBtn.parentNode && !document.getElementById('pwa-mobile-install-btn')) {
            var mBtn = document.createElement('button');
            mBtn.id = 'pwa-mobile-install-btn';
            mBtn.type = 'button';
            mBtn.title = 'Install App';
            mBtn.className = 'flex items-center gap-1 px-2.5 py-1.5 bg-neutral-900 hover:bg-black text-white rounded-xl text-xs font-semibold cursor-pointer transition-colors shrink-0 shadow-2xs';
            mBtn.innerHTML = dlSvg + '<span>App</span>';
            mBtn.addEventListener('click', triggerPwaInstall);
            mobileSettingsBtn.parentNode.insertBefore(mBtn, mobileSettingsBtn.parentNode.firstChild);
          }

          // 2. Desktop header Install button
          var desktopHeader = document.querySelector('header');
          if (desktopHeader && desktopHeader.lastElementChild && !document.getElementById('pwa-desktop-install-btn')) {
            var dBtn = document.createElement('button');
            dBtn.id = 'pwa-desktop-install-btn';
            dBtn.type = 'button';
            dBtn.title = 'Install Budget Choice App';
            dBtn.className = 'flex items-center gap-1.5 px-3 py-1.5 bg-neutral-900 hover:bg-black text-white rounded-xl text-xs font-semibold cursor-pointer transition-colors shrink-0 shadow-2xs';
            dBtn.innerHTML = dlSvg + '<span>Install App</span>';
            dBtn.addEventListener('click', triggerPwaInstall);
            desktopHeader.lastElementChild.insertBefore(dBtn, desktopHeader.lastElementChild.firstChild);
          }

          // 3. Login page Install button
          var loginForm = document.querySelector('#root .bg-neutral-900 form');
          if (loginForm && loginForm.parentNode && !document.getElementById('pwa-login-install-btn')) {
            var lBtn = document.createElement('button');
            lBtn.id = 'pwa-login-install-btn';
            lBtn.type = 'button';
            lBtn.className = 'mt-3 w-full py-2.5 px-4 rounded-xl bg-neutral-800 hover:bg-neutral-700 border border-emerald-500/40 text-emerald-300 font-bold text-xs flex items-center justify-center gap-2 cursor-pointer transition shadow-xs';
            lBtn.innerHTML = dlSvg + '<span>অ্যাপ হিসেবে ইনস্টল করুন (Install App)</span>';
            lBtn.addEventListener('click', triggerPwaInstall);
            loginForm.parentNode.insertBefore(lBtn, loginForm.nextSibling);
          }

          // 4. Smart 1-Click Banner when Chrome native prompt is ready
          var dismissed = false;
          try {
            dismissed = sessionStorage.getItem('pwa_banner_dismissed') === '1';
          } catch (e) {}

          if (window.__deferredPwaPrompt && !dismissed && !document.getElementById('pwa-install-banner')) {
            var banner = document.createElement('div');
            banner.id = 'pwa-install-banner';
            banner.className = 'fixed bottom-20 md:bottom-6 left-3 sm:left-6 z-40 flex items-center gap-2.5 bg-neutral-900/95 backdrop-blur text-white p-2.5 pr-3 rounded-2xl shadow-2xl border border-emerald-500/40 max-w-[300px]';
            banner.innerHTML =
              '<img src="/pwa-192x192.png" alt="App" class="w-9 h-9 rounded-xl shrink-0 border border-white/10" />' +
              '<div class="min-w-0 flex-1">' +
                '<div class="text-xs font-bold leading-tight truncate">Budget Choice App</div>' +
                '<div class="text-[10px] text-neutral-300 truncate">১ ক্লিকে অ্যাপ ইনস্টল করুন</div>' +
              '</div>' +
              '<button type="button" id="pwa-banner-install" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-[11px] cursor-pointer transition shrink-0">Install</button>' +
              '<button type="button" id="pwa-banner-close" class="p-1 text-neutral-400 hover:text-white text-xs cursor-pointer shrink-0" aria-label="Close">✕</button>';

            document.body.appendChild(banner);
            var installAction = document.getElementById('pwa-banner-install');
            var closeAction = document.getElementById('pwa-banner-close');
            if (installAction) installAction.addEventListener('click', triggerPwaInstall);
            if (closeAction) {
              closeAction.addEventListener('click', function() {
                try { sessionStorage.setItem('pwa_banner_dismissed', '1'); } catch (e) {}
                banner.remove();
              });
            }
          }
        }

        window.addEventListener('pwa-install-ready', scanForPwaInstall);
        window.addEventListener('appinstalled', function() {
          pwaInstalledFlag = true;
          window.__deferredPwaPrompt = null;
          removeAllPwaInstallUi();
        });

        var observer = new MutationObserver(function() {
          scanForModal();
          scanForCourierSync();
          scanForPwaInstall();
        });
        observer.observe(document.body, { childList: true, subtree: true });
        scanForModal();
        scanForCourierSync();
        scanForPwaInstall();
      })();
    </script>
  </body>
</html>

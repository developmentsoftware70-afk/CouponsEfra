<style>
    /* Exact Match Sidebar UI */
    .side-bar-wrap {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 15px 0 0 !important;
        font-family: 'Plus Jakarta Sans', sans-serif;
        top: 130px !important; /* Adjusted so it is not cut off by the header */
    }
    
    /* Search Box */
    .section-search-box {
        margin-top: 5px;
        margin-bottom: 25px;
    }
    .section-search-box form {
        position: relative;
    }
    .section-search-box .form--control {
        width: 100%;
        padding: 10px 15px 10px 40px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
        color: #334155;
        background: #ffffff;
        box-shadow: none;
    }
    .section-search-box .form--control::placeholder {
        color: #94a3b8;
    }
    .section-search-box .form--control:focus {
        border-color: #cbd5e1;
        outline: none;
    }
    .section-search-box button {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 15px;
        padding: 0;
    }

    /* Categories/Stores Sections */
    .categories {
        margin-bottom: 18px !important;
        border: none !important;
        padding: 0 !important;
    }
    .categories .title {
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        margin-bottom: 12px !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 10px !important;
        border-bottom: 1px solid #e2e8f0 !important;
        text-transform: none !important;
        letter-spacing: normal !important;
    }
    /* Downward chevron arrow */
    .categories .title::after {
        content: '\f107'; /* FontAwesome angle-down */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        font-size: 12px;
        color: #334155;
        display: block !important;
        width: auto !important;
        height: auto !important;
        background: none !important;
        margin: 0 !important;
    }

    /* Scrollable List container (Shows 5 items cleanly, rest scroll) */
    .category-list {
        max-height: 150px;
        overflow-y: auto;
        padding: 2px 12px 2px 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .category-list .form--check {
        margin-bottom: 0 !important;
    }
    /* Custom Scrollbar to match screenshot */
    .category-list::-webkit-scrollbar {
        width: 8px;
    }
    .category-list::-webkit-scrollbar-track {
        background: #f8fafc; 
    }
    .category-list::-webkit-scrollbar-thumb {
        background: #cbd5e1; 
        border-radius: 4px;
    }

    /* Checkbox Design */
    .form--check {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        margin-bottom: 0 !important;
        cursor: pointer;
    }
    
    /* Native Checkbox Styled */
    .form-check-input {
        width: 16px !important;
        height: 16px !important;
        min-width: 16px !important;
        margin-right: 12px !important;
        margin-top: 0 !important;
        cursor: pointer;
        border: 1px solid #cbd5e1 !important;
        border-radius: 3px !important;
        accent-color: #0ea5e9 !important; /* Sky blue */
        display: inline-block !important;
    }
    
    .form-check-label {
        font-size: 13.5px !important;
        color: #334155 !important;
        cursor: pointer;
        font-weight: 400 !important;
        margin: 0 !important;
        line-height: 1.4 !important;
        display: inline-block !important;
        width: auto !important;
        white-space: nowrap !important;
    }
    
    /* Ad banners (styled like the Google preferred source button) */
    .sidebar-add-wrap {
        margin-top: 20px;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        padding: 5px;
    }
    .sidebar-add-wrap img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 4px;
    }

    /* Show more buttons hidden inside list since it scrolls */
    .show-more-button, .show-more-button-stores {
        display: none !important; 
    }
    
    /* Force all items to be visible so the scrollbar works (overrides JS hide logic) */
    .check-item, .check-item-stores {
        display: block !important;
    }

    /* Real-time filtering hide state */
    .check-item.ck-sidebar-hidden, .check-item-stores.ck-sidebar-hidden {
        display: none !important;
    }
    .ck-sidebar-no-match {
        font-size: 12px;
        color: #94a3b8;
        padding: 8px 0;
        font-style: italic;
        display: none;
    }
</style>

<div class="side-bar-wrap">
    <div class="section-search-box mb-4">
        <form onsubmit="return false;">
            <input class="form--control" id="searchValue" name="sidebar_search" type="text" placeholder="@lang('Search')" autocomplete="off">
            <button type="button"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>
    @php
        $cats = $sidebarCategories ?? $categories ?? [];
        $catPrefix = $categoryPrefix ?? 'categories_';
        $catTitle = $categoryTitle ?? __('Categories');
        $catEmptyText = $categoryEmptyText ?? __('No categories found');
        $stors = $sidebarStores ?? $stores ?? [];
        $storPrefix = $storePrefix ?? 'stores_';
    @endphp

    @if(!empty($cats) && count($cats) > 0)
    <div class="categories" id="sidebarCategoriesWrap">
        <h6 class="title">{{ $catTitle }}</h6>
        <div class="category-list" id="sidebarCategoryList">
            @php
                $categoryCount = count($cats);
            @endphp
            @foreach ($cats as $item)
                <div class="check-item">
                    <div class="form--check categories-search mb-2">
                        <input class="form-check-input filter-by-category" name="{{$catPrefix}}{{$loop->iteration}}" type="checkbox" value="{{ $item->id ?? $item->title ?? '' }}" id="{{$catPrefix}}{{$loop->iteration}}">
                        <label for="{{$catPrefix}}{{$loop->iteration}}" class="form-check-label">{{ $item->name ?? $item->title ?? '' }}</label>
                    </div>
                </div>
            @endforeach
            <div class="ck-sidebar-no-match no-cat-match">{{ $catEmptyText }}</div>
        </div>
    </div>
    @endif

    @if(!empty($stors) && count($stors) > 0)
    <div class="categories" id="sidebarStoresWrap">
        <h6 class="title">@lang('Stores')</h6>
        <div class="category-list" id="sidebarStoreList">
            @php
                $storeCount = count($stors);
            @endphp
            @foreach ($stors as $item)
            <div class="check-item-stores">
                <div class="form--check categories-search mb-2">
                    <input class="form-check-input filter-by-stores" id="{{$storPrefix}}{{$loop->iteration}}" name="{{$storPrefix}}{{$loop->iteration}}"
                        type="checkbox" value="{{ $item->id ?? '' }}">
                    <label for="{{$storPrefix}}{{$loop->iteration}}" class="form-check-label">{{ $item->name ?? '' }}</label>
                </div>
            </div>
            @endforeach
            <div class="ck-sidebar-no-match no-store-match">@lang('No stores found')</div>
        </div>
    </div>
    @endif
    @php
        $firstAd = App\Models\Ad::first();
        $secondAd = App\Models\Ad::skip(1)->first();
    @endphp
    @if(($showAds ?? true) && $firstAd)
        <div class="categories">
            <!-- ad image start -->
            <div class="sidebar-add-wrap position-relative">
            <div class="long-add-wrap--thumb">
                    <a href="{{@$firstAd->link}}" target="_blank">
                        <img src="{{ getImage(getFilePath('adImage') . '/' .@$firstAd->image) }}" alt="">
                    </a>
            </div>
            </div>
            <!-- ad image end -->
        </div>
    @endif
    @if(($showAds ?? true) && $secondAd)
        <div class="categories">
            <!-- ad image start -->
            <div class="sidebar-add-wrap position-relative">
            <div class="long-add-wrap--thumb">
                    <a href="{{@$secondAd->link}}" target="_blank">
                        <img src="{{ getImage(getFilePath('adImage') . '/' . @$secondAd->image) }}" alt="">
                    </a>
            </div>
            </div>
            <!-- ad image end -->
        </div>
    @endif
</div>

<script>
    window.ckCategoryStoreMap = @json($categoryStoreMap ?? []);

    (function () {
        window.ckGetCategoryStoreSet = function (categoryIds) {
            var map = window.ckCategoryStoreMap || {};
            if (!categoryIds || !categoryIds.length || !Object.keys(map).length) {
                return null;
            }
            var allowed = new Set();
            categoryIds.forEach(function (catId) {
                var list = map[catId] || map[String(catId)] || [];
                list.forEach(function (sid) {
                    allowed.add(String(sid));
                });
            });
            return allowed;
        };

        function filterListItems(listSelector, itemSelector, emptySelector, q, allowedSet, searchBonusSet) {
            var items = document.querySelectorAll(listSelector + ' ' + itemSelector);
            var visibleCount = 0;

            items.forEach(function (item) {
                var input = item.querySelector('input');
                var label = item.querySelector('label');
                var text = label ? label.textContent.toLowerCase() : '';
                var itemVal = input ? String(input.value || '') : '';

                var allowedByCategory = !allowedSet || allowedSet.has(itemVal);
                if (!allowedByCategory && input && input.checked) {
                    input.checked = false;
                }

                var matchesSearch = !q || text.indexOf(q) !== -1 || (searchBonusSet && searchBonusSet.has(itemVal));
                if (allowedByCategory && matchesSearch) {
                    item.classList.remove('ck-sidebar-hidden');
                    visibleCount++;
                } else {
                    item.classList.add('ck-sidebar-hidden');
                }
            });

            var emptyEl = document.querySelector(listSelector + ' ' + emptySelector);
            if (emptyEl) {
                emptyEl.style.display = (items.length > 0 && visibleCount === 0 && (q || allowedSet)) ? 'block' : 'none';
            }

            return visibleCount;
        }

        window.ckSyncSidebarFilters = function () {
            var searchInput = document.getElementById('searchValue');
            var q = searchInput ? (searchInput.value || '').trim().toLowerCase() : '';

            var selectedCategories = [];
            document.querySelectorAll('#sidebarCategoryList .filter-by-category:checked').forEach(function (cb) {
                if (cb.value) selectedCategories.push(String(cb.value));
            });

            var matchedCatIds = [];
            if (q) {
                document.querySelectorAll('#sidebarCategoryList .check-item').forEach(function (item) {
                    var input = item.querySelector('input');
                    var label = item.querySelector('label');
                    var text = label ? label.textContent.toLowerCase() : '';
                    if (input && input.value && text.indexOf(q) !== -1) {
                        matchedCatIds.push(String(input.value));
                    }
                });
            }

            var allowedStores = window.ckGetCategoryStoreSet(selectedCategories);
            var searchMatchedCatStores = q ? window.ckGetCategoryStoreSet(matchedCatIds) : null;
            var catVisible = filterListItems('#sidebarCategoryList', '.check-item', '.no-cat-match', q, null, null);
            var storeVisible = filterListItems('#sidebarStoreList', '.check-item-stores', '.no-store-match', q, allowedStores, searchMatchedCatStores);

            var catWrap = document.getElementById('sidebarCategoriesWrap');
            var storeWrap = document.getElementById('sidebarStoresWrap');

            if (catWrap && storeWrap) {
                if (q && catVisible === 0 && storeVisible > 0) {
                    catWrap.style.display = 'none';
                    storeWrap.style.display = '';
                } else if (q && storeVisible === 0 && catVisible > 0) {
                    storeWrap.style.display = 'none';
                    catWrap.style.display = '';
                } else {
                    catWrap.style.display = '';
                    storeWrap.style.display = '';
                }
            }

            return { allowedStores: allowedStores, catVisible: catVisible, storeVisible: storeVisible };
        };

        document.addEventListener('input', function (e) {
            if (e.target && e.target.id === 'searchValue') {
                window.ckSyncSidebarFilters();
            }
        });
        document.addEventListener('keyup', function (e) {
            if (e.target && e.target.id === 'searchValue') {
                window.ckSyncSidebarFilters();
            }
        });
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('filter-by-category')) {
                window.ckSyncSidebarFilters();
            }
        });

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', window.ckSyncSidebarFilters);
        } else {
            window.ckSyncSidebarFilters();
        }
    })();
</script>

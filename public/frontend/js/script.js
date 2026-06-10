document.addEventListener("DOMContentLoaded", function () {

    const dropdowns = document.querySelectorAll(".drop-down")
    if (dropdowns.length > 0) {
        dropdowns.forEach(dropdown => {
        const toggle = dropdown.querySelector(".drop-button")
        const menu = dropdown.querySelector(".drop-down-content")
        toggle.addEventListener("click", () => {
            menu.style.display = menu.style.display === "block" ? "none" : "block"
        })
        })
        document.addEventListener("click", (e) => {
        if (!e.target.closest(".drop-down")) {
            document.querySelectorAll(".drop-down-content").forEach(m => {
                m.style.display = "none"
            })
        }
    })
    }

    const menuToggle = document.querySelector('.menu-toggle')
    const navigation = document.querySelector('.navigation')
    if (menuToggle && navigation) {
        menuToggle.addEventListener('click', () => {
            navigation.classList.toggle('nav-open')
            const icon = menuToggle.querySelector('i')
            icon.classList.toggle('bx-menu')
            icon.classList.toggle('bx-x')
        })
        document.addEventListener('click', (e) => {
        if (!navigation.contains(e.target) && !menuToggle.contains(e.target)) {
            navigation.classList.remove('nav-open')
            const icon = menuToggle.querySelector('i')
            icon.classList.replace('bx-x', 'bx-menu')
        }
    })
    }

    if(document.querySelector('.heroBannerSwiper')){
        const heroBannerSwiper = new Swiper(".heroBannerSwiper", {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        }
        })
    }
    if(document.querySelector('.chooseUsSwiper')){
        const chooseUsSwiper = new Swiper(".chooseUsSwiper", {
        slidesPerView: 1,
        spaceBetween: 10,
        loop: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },
        breakpoints: {
        640: {
          slidesPerView: 2,
          spaceBetween: 20,
        },
        768: {
          slidesPerView: 3,
          spaceBetween: 40,
        },
      },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        })
    }
    if(document.querySelector('.testimonialsSwiper')){
        const testimonialsSwiper = new Swiper(".testimonialsSwiper", {
        grabCursor: true,
        effect: "creative",
        loop: true,        
        initialSlide: 2,
        direction: "vertical",
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        },
        creativeEffect: {
            prev: {
            translate: ["15%", "-30%", -400],
            },
            active:{
                translate: [-25, "-30%", -400 ]
            },
            next: {
            translate: [0,"100%", 0],
            },
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        })
    }
    if(document.querySelector('.valueSwiper')){
        const valueSwiper = new Swiper(".valueSwiper", {
        slidesPerView: 1,
        spaceBetween: 10,
        loop: true,
        breakpoints: {
        305: {
            slidesPerView: 2,
            spaceBetween: 10,
            },
        380: {
            slidesPerView: 3,
            spaceBetween: 10,
        },
        640: {
            slidesPerView: 3,
            spaceBetween: 20,
        },
        768: {
            slidesPerView: 5,
            spaceBetween: 30,
        },
        1024: {
          slidesPerView: 7,
          spaceBetween: 30,
        },
        },
        // autoplay: {
        //     delay: 2500,
        //     disableOnInteraction: false,
        // }
        })
    }


    const faqBoxes = document.querySelectorAll('.faq-box')
    if(faqBoxes.length > 0){
        faqBoxes.forEach(faq =>{
            faq.addEventListener('click', () => {
            const isOpen = faq.classList.contains('open');
            faqBoxes.forEach(b => b.classList.remove('open'))
            if (!isOpen) faq.classList.add('open')
        })
      })
    }


    // CONACT PAGE SCRIPT //

    // ── Helpers ──//
    function setError(inputId, errId, show) {
        const input = document.getElementById(inputId)
        const err   = document.getElementById(errId)
        if (show) {
            input.classList.add('field-error')
            err.classList.add('visible')
        } else {
            input.classList.remove('field-error')
            err.classList.remove('visible')
        }
    }

    // Clear error on user input
    if(document.querySelector('.contact-form-wrap')){
        const errMap = { 'full-name': 'err-name', 'phone': 'err-phone', 'email': 'err-email', 'message': 'err-message' }
        Object.keys(errMap).forEach(id => {
        document.getElementById(id).addEventListener('input', () => setError(id, errMap[id], false))
    })
    }

    function isValidEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)}
    function isValidPhone(v) { return /^[\d\s\+\-]{7,15}$/.test(v) }

    function handleSubmit() {
        const name    = document.getElementById('full-name').value.trim()
        const phone   = document.getElementById('phone').value.trim()
        const email   = document.getElementById('email').value.trim()

        let valid = true;
        if (!name)                    { setError('full-name', 'err-name',    true); valid = false }
        if (!isValidPhone(phone))     { setError('phone',     'err-phone',   true); valid = false }
        if (!isValidEmail(email))     { setError('email',     'err-email',   true); valid = false }
        if (!valid) return;

        // Show success popup
        document.getElementById('successPopup').classList.add('show')

        // Reset form
        document.getElementById('full-name').value = ''
        document.getElementById('phone').value = ''
        document.getElementById('email').value = ''
        document.getElementById('product').selectedIndex = 0
    }

    function closePopup() {
        document.getElementById('successPopup').classList.remove('show')
    }

    // Close on backdrop click or Escape key
    if(document.querySelector('.contact-form-wrap')){
        document.getElementById("submit-btn").addEventListener("click", handleSubmit)
        document.getElementById("pop-up-close").addEventListener("click", closePopup)
        document.getElementById('successPopup').addEventListener('click', e => { if (e.target.id === 'successPopup') closePopup() })
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closePopup() })
    }

 // ── Filter Logic ──
    const allTabGroups = document.querySelectorAll('.filter-tabs')
    const sections = document.querySelectorAll('.category-section')
    if (allTabGroups.length > 0 && sections.length > 0) {

        const VALID_CATS = ['all', 'biogas', 'solar', 'boats', 'frp']

        function applyFilter(cat, pushState = true) {
            const safeCat = VALID_CATS.includes(cat) ? cat : 'all'
            let anyVisible = false

            sections.forEach(sec => {
                const secCat = sec.getAttribute('data-cat')
                if (safeCat === 'all' || secCat === safeCat) {
                    sec.classList.remove('hidden')
                    anyVisible = true
                } else {
                    sec.classList.add('hidden')
                }
            })

            const noResults = document.getElementById('noResults')
            if (noResults) noResults.classList.toggle('visible', !anyVisible)

            allTabGroups.forEach(group => {
                group.querySelectorAll('.filter-tab').forEach(tab => {
                    tab.classList.toggle('active', tab.getAttribute('data-cat') === safeCat)
                })
            })

            if (pushState) {
                const url = safeCat === 'all'
                    ? window.location.pathname
                    : `${window.location.pathname}?cat=${safeCat}`
                history.pushState({ cat: safeCat }, '', url)
            }

            if (safeCat !== 'all') {
                const target = document.getElementById('cat-' + safeCat)
                if (target) {
                    setTimeout(() => {
                        const top = target.getBoundingClientRect().top + window.scrollY - 120
                        window.scrollTo({ top: top, behavior: 'smooth' })
                    }, 60)
                }
            }
        }

        allTabGroups.forEach(group => {
            group.querySelectorAll('.filter-tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    applyFilter(tab.getAttribute('data-cat'))
                })
            })
        })

        window.addEventListener('popstate', e => {
            const cat = e.state?.cat || new URLSearchParams(window.location.search).get('cat') || 'all'
            applyFilter(cat, false)
        })

        const initCat = new URLSearchParams(window.location.search).get('cat') || 'all'
        applyFilter(initCat, false)
    }
        // ── Enquiry Popup Logic ──
        const overlay    = document.getElementById('enqOverlay')
        const enqClose   = document.getElementById('enqClose')
        const formWrap   = document.getElementById('enqFormWrap')
        const successDiv = document.getElementById('enqSuccess')

        function openEnquiry(productName) {

            // Header update
            const tag  = productName || 'Enquiry';
            document.getElementById('enqProductTag').textContent = tag;
            document.getElementById('enqProductName').textContent = 'Talk to Our Team';

            const sel = document.getElementById('enqProduct');

            // 🔥 STEP 1: Load products dynamically
            fetch('/enquiry/products')
                .then(res => res.json())
                .then(res => {

                    if (!res.status) return;

                    // Build options
                    let options = '<option value="" disabled>Select a product</option>';

                    res.data.forEach(product => {
                        options += `<option value="${product.id}">
                                        ${product.name}
                                    </option>`;
                    });

                    sel.innerHTML = options;

                    // 🔥 STEP 2: Pre-select matching product
                    let matched = false;

                    for (let i = 0; i < sel.options.length; i++) {
                        if (sel.options[i].text === productName) {
                            sel.selectedIndex = i;
                            matched = true;
                            break;
                        }
                    }

                    if (!matched) sel.selectedIndex = 0;
                });

            // Reset form + hide success
            clearEnqErrors();
            formWrap.style.display = 'flex';
            successDiv.classList.remove('show');

            // Show overlay
            overlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeEnquiry() {
            overlay.classList.remove('show')
            document.body.style.overflow = ''
        }

        // Attach to all enquiry buttons
        document.querySelectorAll('.product-enquiry-btn, .quote-button, .book-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const card = btn.closest('.product-card-new')
                const name = card ? card.querySelector('.product-card-title')?.textContent : ''
                openEnquiry(name || '')
            });
        });

        // Also wire the header "ENQUIRY NOW" button
        document.querySelectorAll('.primary-button').forEach(btn => {
            if (btn.textContent.trim() === 'ENQUIRY NOW') {
                btn.addEventListener('click', () => openEnquiry(''))
            }
        })

        if(overlay){
            enqClose.addEventListener('click', closeEnquiry)
            document.getElementById('enqSuccessClose').addEventListener('click', closeEnquiry)
            overlay.addEventListener('click', e => { if (e.target === overlay) closeEnquiry() })
            document.addEventListener('keydown', e => { if (e.key === 'Escape') closeEnquiry() })

        // ── Validation helpers ── //
        function setEnqErr(inputId, errId, show, msg) {
            const el  = document.getElementById(inputId)
            const err = document.getElementById(errId)
            if (show) {
                el.classList.add('enq-err')
                if (msg) err.querySelector('span') && (err.lastChild.textContent = ' ' + msg)
                err.classList.add('show')
            } else {
                el.classList.remove('enq-err')
                err.classList.remove('show')
            }
        }
        function clearEnqErrors() {
            [['enqName','enqNameErr'],['enqPhone','enqPhoneErr'],['enqEmail','enqEmailErr']].forEach(([i,e]) => setEnqErr(i,e,false))
        }

        // Clear on input
        [['enqName','enqNameErr'],['enqPhone','enqPhoneErr'],['enqEmail','enqEmailErr']].forEach(([id, err]) => {
            document.getElementById(id).addEventListener('input', () => setEnqErr(id, err, false))
        });

        function isValidEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) }
        function isValidPhone(v) { return /^[\d\s\+\-]{7,15}$/.test(v) }

        document.getElementById('enqSubmit').addEventListener('click', () => {
            const name  = document.getElementById('enqName').value.trim()
            const phone = document.getElementById('enqPhone').value.trim()
            const email = document.getElementById('enqEmail').value.trim()

            let valid = true;
            if (!name)               { setEnqErr('enqName',  'enqNameErr',  true); valid = false }
            if (!isValidPhone(phone)) { setEnqErr('enqPhone', 'enqPhoneErr', true); valid = false }
            if (!isValidEmail(email)) { setEnqErr('enqEmail', 'enqEmailErr', true); valid = false }
            if (!valid) return;

            // Hide form, show success
            formWrap.style.display = 'none'
            successDiv.classList.add('show')

            // Reset form fields
            ['enqName','enqPhone','enqEmail','enqLocation','enqQuantity','enqMessage'].forEach(id => {
                document.getElementById(id).value = ''
            })
            document.getElementById('enqProduct').selectedIndex = 0
            clearEnqErrors()
        })     
        }


// ── FAQ Category Filter & Search ──
        const catTabs = document.querySelectorAll('.faq-cat-tab')
        const faqGroups = document.querySelectorAll('.faq-group')
        if (catTabs.length > 0 && faqGroups.length > 0) {

            const faqSearch = document.getElementById('faqSearch')
            const searchClear = document.getElementById('searchClear')
            const noFaqResults = document.getElementById('noFaqResults')

            // Cache original HTML on first load
            document.querySelectorAll('.faq-box').forEach(box => {
                box._origQ = box.querySelector('.faq-question h4')?.innerHTML || ''
                box._origA = box.querySelector('.faq-answer')?.innerHTML || ''
            })

            function highlightText(box, term) {
                const q = box.querySelector('.faq-question h4')
                const a = box.querySelector('.faq-answer')
                if (!q || !a) return
                if (box._origQ) q.innerHTML = box._origQ
                if (box._origA) a.innerHTML = box._origA
                if (!term) return
                const rx = new RegExp(`(${term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi')
                q.innerHTML = q.innerHTML.replace(rx, '<mark>$1</mark>')
                a.innerHTML = a.innerHTML.replace(rx, '<mark>$1</mark>')
            }

            // After highlight, recalculate heights (innerHTML changed = scrollHeight changed)
            function refreshOpenHeights() {
                document.querySelectorAll('.faq-box.open').forEach(box => {
                    const answer = box.querySelector('.faq-answer')
                    if (answer) answer.style.maxHeight = answer.scrollHeight + 'px'
                })
            }

            // Scroll faqContent into view with 300px offset from top
            function scrollToFaqContent() {
                const faqContent = document.getElementById('faqContent')
                if (!faqContent) return
                const top = faqContent.getBoundingClientRect().top + window.scrollY - 300
                window.scrollTo({ top, behavior: 'smooth' })
            }

            function applyCategory(cat) {
                catTabs.forEach(t => t.classList.toggle('active', t.dataset.cat === cat))
                faqGroups.forEach(g => {
                    const show = cat === 'all' || g.dataset.cat === cat
                    g.classList.toggle('hidden', !show)
                })
                if (faqSearch) faqSearch.value = ''
                if (searchClear) searchClear.classList.remove('visible')
                document.querySelectorAll('.faq-box').forEach(box => {
                    box.style.display = ''
                    highlightText(box, '')
                })
                if (noFaqResults) noFaqResults.classList.remove('show')
                refreshOpenHeights()
                scrollToFaqContent()
            }

            catTabs.forEach(tab => {
                tab.addEventListener('click', () => applyCategory(tab.dataset.cat))
            })

            if (faqSearch && searchClear) {
                let searchScrollTimer = null
                faqSearch.addEventListener('input', () => {
                    const term = faqSearch.value.trim().toLowerCase()
                    searchClear.classList.toggle('visible', term.length > 0)

                    faqGroups.forEach(g => g.classList.remove('hidden'))
                    catTabs.forEach(t => t.classList.toggle('active', t.dataset.cat === 'all'))

                    let anyVisible = false
                    document.querySelectorAll('.faq-box').forEach(box => {
                        const qText = box._origQ.toLowerCase()
                        const aText = box._origA.toLowerCase()
                        const match = !term || qText.includes(term) || aText.includes(term)
                        box.style.display = match ? '' : 'none'
                        if (match) {
                            anyVisible = true
                            highlightText(box, term)
                            if (term) {
                                box.classList.add('open')
                            }
                        } else {
                            highlightText(box, '')
                            box.classList.remove('open')
                        }
                    })

                    // After toggling open/closed + innerHTML changes, recalculate heights
                    refreshOpenHeights()
                    document.querySelectorAll('.faq-box:not(.open)').forEach(box => {
                        const answer = box.querySelector('.faq-answer')
                        if (answer) answer.style.maxHeight = '0px'
                    })

                    faqGroups.forEach(g => {
                        const visibleBoxes = [...g.querySelectorAll('.faq-box')].filter(b => b.style.display !== 'none')
                        g.classList.toggle('hidden', visibleBoxes.length === 0)
                    })

                    if (noFaqResults) noFaqResults.classList.toggle('show', !anyVisible)

                    // Scroll faqContent into view after a short debounce
                    clearTimeout(searchScrollTimer)
                    searchScrollTimer = setTimeout(scrollToFaqContent, 300)
                })

                searchClear.addEventListener('click', () => {
                    faqSearch.value = ''
                    searchClear.classList.remove('visible')
                    applyCategory('all')
                })
            }
        }

    // SCROLLING ANIMATION //
    function scrollingElements(showClass,elementClass){
        if(elementClass.length != 0){
            const observer = new IntersectionObserver((entries)=>{
             entries.forEach((entry)=>{
            if(entry.isIntersecting){
            entry.target.classList.add(showClass)
            }else{
            entry.target.classList.remove(showClass)
            null
            }
        })
        }, {
            threshold: 0.2
        })

        const elements = document.querySelectorAll(elementClass)
        elements.forEach((el)=>observer.observe(el))
        }
    }

    scrollingElements('banner-image-show','.banner-image-from')
    scrollingElements('banner-headline-show','.banner-headline-from')
    scrollingElements('visible','.reveal')
    scrollingElements('visible','.header-reveal')

})
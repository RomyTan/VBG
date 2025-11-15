    <!-- ================= FOOTER ================= -->
    <footer>
        <!-- Your future footer content goes here -->
    </footer>

    <!-- ================= SCRIPTS ================= -->
    <script>
        // Scroll to next section when clicking mouse icon
    const scrollMouse = document.querySelector('.scroll-mouse');
    const nextSection = document.querySelector('#next-section');

    if (scrollMouse && nextSection) {
        scrollMouse.addEventListener('click', () => {
            nextSection.scrollIntoView({
                behavior: 'smooth'
            });
        });
    }

    // ===== Guests dropdown: change label when clicking option =====
    const guestSelectSpan = document.querySelector('.guest-select span');
    const guestOptions = document.querySelectorAll('.guest-options li');

    if (guestSelectSpan && guestOptions.length) {
        guestOptions.forEach(option => {
            option.addEventListener('click', () => {
                const text = option.querySelector('span').textContent;

                // Ubah teks di tombol utama (4 Guests -> 8 Guests, dll)
                guestSelectSpan.textContent = text;

                // Update active state
                guestOptions.forEach(o => o.classList.remove('active-option'));
                option.classList.add('active-option');
            });
        });
    }

    // ===== Star rating: aktifkan sesuai data-rating =====
    document.querySelectorAll('.villa-stars').forEach(starBlock => {
        const rating = Number(starBlock.dataset.rating || 5); // default 5
        const starImgs = starBlock.querySelectorAll('img');

        starImgs.forEach((img, index) => {
            if (index < rating) {
                img.classList.add('active');
            }
        });
    });
    </script>

    <script>
    // ==== TESTIMONIAL SLIDER ====
    const testimonialData = [
        {
            text: "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec et lectus euismod, auctor mi nec, efficitur magna. Sed id augue vitae eros vestibulum sodales aliquet eget mi. Proin ut odio consequat.",
            name: "Client One"
        },
        {
            text: "Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae.",
            name: "Another Client"
        },
        {
            text: "Etiam at nulla justo. Integer at ligula in elit bibendum ullamcorper. Suspendisse potenti. Vivamus consequat, neque eget dapibus rutrum, justo lacus fermentum turpis, et sagittis lorem nibh id lorem.",
            name: "Happy Guest"
        }
    ];

    const testimonialTextEl = document.querySelector('.testimonial-text');
    const testimonialNameEl = document.querySelector('.testimonial-name');
    const testimonialDots   = document.querySelectorAll('.testimonial-dot');

    let testimonialIndex = 0;
    let testimonialTimer = null;

    function showTestimonial(idx) {
        if (!testimonialTextEl || !testimonialNameEl || !testimonialDots.length) return;

        testimonialIndex = idx;

        testimonialTextEl.textContent = testimonialData[idx].text;
        testimonialNameEl.textContent = testimonialData[idx].name;

        testimonialDots.forEach((dot, i) => {
            dot.classList.toggle('active', i === idx);
        });
    }

    function startTestimonialAuto() {
        clearInterval(testimonialTimer);
        testimonialTimer = setInterval(() => {
            const next = (testimonialIndex + 1) % testimonialData.length;
            showTestimonial(next);
        }, 7000);
    }

    if (testimonialDots.length) {
        testimonialDots.forEach(dot => {
            dot.addEventListener('click', () => {
                const idx = Number(dot.dataset.index || 0);
                showTestimonial(idx);
                startTestimonialAuto();
            });
        });

        showTestimonial(0);
        startTestimonialAuto();
    }
</script>


</body>
</html>

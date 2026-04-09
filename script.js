(function(){
    emailjs.init('ji41_f2S0aTrv0-ro');
})();

AOS.init({
    duration: 1000,
    once: true,
    offset: 100
});

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;
    if (window.scrollY > 50) {
        navbar.style.background = 'rgba(255, 255, 255, 0.8)';
        navbar.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
    } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.25)';
        navbar.style.boxShadow = 'none';
    }
});

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() { const el = document.querySelector('.skill-card-1'); if (el) el.classList.add('show'); }, 1000);
    setTimeout(function() { const el = document.querySelector('.skill-card-2'); if (el) el.classList.add('show'); }, 1300);
    setTimeout(function() { const el = document.querySelector('.skill-card-3'); if (el) el.classList.add('show'); }, 1600);
    setTimeout(function() { const el = document.querySelector('.skill-card-4'); if (el) el.classList.add('show'); }, 1900);
    setTimeout(function() { const el = document.querySelector('.skill-card-5'); if (el) el.classList.add('show'); }, 2200);
});

document.addEventListener('click', function(e) {
    const clickEffect = document.querySelector('.click-effect');
    if (!clickEffect) return;
    clickEffect.style.left = e.clientX + 'px';
    clickEffect.style.top = e.clientY + 'px';
    clickEffect.classList.add('active');
    setTimeout(() => { clickEffect.classList.remove('active'); }, 600);
});

document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.certificates-tab');
    const contents = document.querySelectorAll('.certificates-content');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            tabs.forEach(t => t.classList.remove('active'));
            contents.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            const target = document.getElementById(`${tabId}-content`);
            if (target) target.classList.add('active');
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('certificateModal');
    const modalImg = document.getElementById('certificateModalImg');
    const closeBtn = document.querySelector('.certificate-modal-close');
    const certificateImages = document.querySelectorAll('.certificate-image');
    if (!modal || !modalImg || !closeBtn) return;
    certificateImages.forEach(image => {
        image.addEventListener('click', function() {
            const certificateSrc = this.getAttribute('data-certificate');
            modalImg.src = `assets/${certificateSrc}`;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });
    closeBtn.addEventListener('click', function() { modal.classList.remove('active'); document.body.style.overflow = 'auto'; });
    modal.addEventListener('click', function(e) { if (e.target === modal) { modal.classList.remove('active'); document.body.style.overflow = 'auto'; } });
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape' && modal.classList.contains('active')) { modal.classList.remove('active'); document.body.style.overflow = 'auto'; } });
});

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contact-form');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const submitBtn = this.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn ? submitBtn.innerHTML : 'Send Message';

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        }

        const params = {
            from_name: this.querySelector('[name="from_name"]').value || this.querySelector('#name').value,
            reply_to: this.querySelector('[name="reply_to"]').value || this.querySelector('#email').value,
            subject: this.querySelector('[name="subject"]').value,
            message: this.querySelector('[name="message"]').value,
            to_email: 'dahliaapriliyana@gmail.com'
        };

        emailjs.send('service_s1clscv', 'template_xfx4ncd', params)
            .then(function(response) {
                console.log('EmailJS response:', response);
                alert('Message sent successfully!');
                if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = originalBtnText; }
                form.reset();
            })
            .catch(function(error) {
                console.error('EmailJS send error:', error);
                alert('Failed to send message. Please check console for details.');
                if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = originalBtnText; }
            });
    });
});
document.addEventListener('DOMContentLoaded', () => {
    
    // Envelope logic
    const envelopeWrapper = document.getElementById('envelope-wrapper');
    const envelopeOverlay = document.getElementById('envelope-overlay');
    if (envelopeWrapper && envelopeOverlay) {
        // Prevent scrolling while envelope is active
        document.body.style.overflow = 'hidden';
        
        envelopeWrapper.addEventListener('click', () => {
            if (!envelopeWrapper.classList.contains('open')) {
                envelopeWrapper.classList.add('open');
                envelopeOverlay.classList.add('hide');
                
                // Restore scrolling after animations finish (0.5s for flap + 0.2s delay for letter + 0.6s letter animation + 0.5s overlay delay + 0.8s fade = total wait around 1.8s, but let's say 2s)
                setTimeout(() => {
                    document.body.style.overflow = '';
                    envelopeOverlay.style.display = 'none';
                }, 2000);
            }
        });
    }


    // Countdown Timer Logic
    if (typeof EVENT_DATE !== 'undefined') {
        const countDownDate = new Date(EVENT_DATE).getTime();

        const x = setInterval(function() {
            const now = new Date().getTime();
            const distance = countDownDate - now;

            if (distance < 0) {
                clearInterval(x);
                document.getElementById("countdown").innerHTML = "Event Started";
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("days").innerHTML = days < 10 ? '0' + days : days;
            document.getElementById("hours").innerHTML = hours < 10 ? '0' + hours : hours;
            document.getElementById("minutes").innerHTML = minutes < 10 ? '0' + minutes : minutes;
            document.getElementById("seconds").innerHTML = seconds < 10 ? '0' + seconds : seconds;
        }, 1000);
    }



    // RSVP Form Submission
    const rsvpForm = document.getElementById('rsvp-form');
    if (rsvpForm) {
        rsvpForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submit-btn');
            const msgBox = document.getElementById('form-message');
            
            submitBtn.disabled = true;
            submitBtn.innerText = 'Submitting...';
            msgBox.className = 'message hidden';

            const formData = new FormData(rsvpForm);

            fetch('api/rsvp_submit.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                msgBox.className = `message ${data.success ? 'success' : 'error'}`;
                msgBox.innerText = data.message;
                
                if (data.success) {
                    rsvpForm.reset();
                    if (data.redirect) {
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 2000);
                    }
                } else {
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Submit RSVP';
                }
            })
            .catch(err => {
                msgBox.className = 'message error';
                msgBox.innerText = 'An error occurred. Please try again.';
                submitBtn.disabled = false;
                submitBtn.innerText = 'Submit RSVP';
            });
        });
    }

    // Intersection Observer for Scroll Animations
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.15
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-in-section').forEach(section => {
        observer.observe(section);
    });
});



<!-- Floating Action Buttons -->
<style>
    .contact-buttons {
        position: fixed;
        bottom: 5rem; /* Adjusted to avoid footer overlap */
        right: 1.5rem;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        transition: transform 0.3s ease, opacity 0.3s ease;
    }
    .contact-buttons.hidden {
        transform: translateY(100px);
        opacity: 0;
    }
    .contact-button {
        width: 3.5rem; /* Larger for desktop */
        height: 3.5rem;
        background: #0185EA;
        backdrop-filter: blur(8px);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease, background 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    .contact-button:hover {
        background:#0185EA;
        transform: scale(1.15);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
    }
    .contact-button i {
        font-size: 1.5rem; /* Larger icons */
    }
    .contact-tooltip {
        position: absolute;
        right: 100%;
        margin-right: 0.75rem;
        background: #0185EA;
        color: white;
        padding: 0.5rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.875rem;
        white-space: nowrap;
        opacity: 0;
        transition: opacity 0.2s ease;
        pointer-events: none;
        font-family: 'Poppins', sans-serif;
    }
    .contact-button:hover .contact-tooltip {
        opacity: 1;
    }
    .toggle-contact {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        width: 3.5rem;
        height: 3.5rem;
        background: rgba(0, 0, 52, 0.8);
        backdrop-filter: blur(8px);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease, background 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        z-index: 1001;
        animation: pulse 2s infinite;
    }
    .toggle-contact:hover {
        background: rgba(0, 0, 33, 1);
        transform: scale(1.15);
    }
    .toggle-contact i {
        font-size: 1.75rem;
        transition: transform 0.3s ease;
    }
    .toggle-contact.active i {
        transform: rotate(45deg);
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    @keyframes bounce {
        0% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
        100% { transform: translateY(0); }
    }
    .animate-bounce {
        animation: bounce 0.6s ease-out forwards;
    }
    @media (max-width: 640px) {
        .contact-buttons {
            bottom: 4rem;
            right: 1rem;
        }
        .contact-button, .toggle-contact {
            width: 2.75rem;
            height: 2.75rem;
        }
        .contact-button i, .toggle-contact i {
            font-size: 1.25rem;
        }
        .contact-tooltip {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            margin-right: 0.5rem;
        }
        .toggle-contact {
            bottom: 1rem;
            right: 1rem;
        }
    }
</style>

<!-- Contact Buttons -->
<div class="contact-buttons" id="contact-buttons">
    <a href="tel:+2347069921621" class="contact-button animate-bounce relative" role="button" tabindex="0" aria-label="Call 247Rents Support at +2347069921621">
        <i class="fas fa-phone-alt"></i>
        <span class="contact-tooltip">Call Support</span>
    </a>
    <a href="mailto:247Rentsbooking@gmail.com" class="contact-button animate-bounce animation-delay-200 relative" role="button" tabindex="0" aria-label="Email 247Rents Support at 247Rentsbooking@gmail.com">
        <i class="fas fa-envelope"></i>
        <span class="contact-tooltip">Email Support</span>
    </a>
    <a href="https://wa.me/+2347069921621" class="contact-button animate-bounce animation-delay-400 relative" role="button" tabindex="0" aria-label="Contact 247Rents Support via WhatsApp at +2348031234567">
        <i class="fab fa-whatsapp"></i>
        <span class="contact-tooltip">WhatsApp Support</span>
    </a>
    <a href="#live-chat" class="contact-button animate-bounce animation-delay-600 relative" role="button" tabindex="0" aria-label="Open Live Chat with 247Rents Support">
        <i class="fas fa-comment-dots"></i>
        <span class="contact-tooltip">Live Chat</span>
    </a>
</div>
<div class="toggle-contact animate-bounce" id="toggle-contact" role="button" tabindex="0" aria-label="Toggle Contact Options">
    <i class="fas fa-plus"></i>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleContact = document.getElementById('toggle-contact');
        const contactButtons = document.getElementById('contact-buttons');

        if (!toggleContact || !contactButtons) {
            console.error('FAB: Contact buttons or toggle not found in DOM');
            return;
        }

        console.log('FAB: Script loaded successfully');
        toggleContact.addEventListener('click', () => {
            contactButtons.classList.toggle('hidden');
            toggleContact.classList.toggle('active');
            console.log('FAB: Toggled visibility', contactButtons.classList.contains('hidden') ? 'Hidden' : 'Visible');
        });

        toggleContact.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleContact.click();
            }
        });

        document.querySelectorAll('.contact-button').forEach(button => {
            button.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    button.click();
                }
            });
        });
    });
</script>

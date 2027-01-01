import {
    createIcons,
    Accessibility,
    Activity,
    Award,
    CalendarPlus,
    Camera,
    Car,
    Check,
    ChevronDown,
    Clock,
    DoorOpen,
    HeartHandshake,
    MapPin,
    Menu,
    MessageCircle,
    Navigation,
    PersonStanding,
    Phone,
    PhoneCall,
    Pill,
    Search,
    Shield,
    ShieldCheck,
    Smile,
    Stethoscope,
} from 'lucide';

createIcons({
    icons: {
        Accessibility,
        Activity,
        Award,
        CalendarPlus,
        Camera,
        Car,
        Check,
        ChevronDown,
        Clock,
        DoorOpen,
        HeartHandshake,
        MapPin,
        Menu,
        MessageCircle,
        Navigation,
        PersonStanding,
        Phone,
        PhoneCall,
        Pill,
        Search,
        Shield,
        ShieldCheck,
        Smile,
        Stethoscope,
    },
});

let fontMultiplier = 1;

function changeFontSize(step) {
    fontMultiplier = Math.min(1.3, Math.max(0.9, fontMultiplier + step * 0.1));
    document.documentElement.style.fontSize = `${16 * fontMultiplier}px`;
}

window.changeFontSize = changeFontSize;

const menuButton = document.getElementById('mobile-menu-btn');
const mobileMenu = document.getElementById('mobile-menu');

menuButton.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
});

document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
    const toggle = dropdown.querySelector('[data-dropdown-toggle]');
    const menu = dropdown.querySelector('[data-dropdown-menu]');

    const setOpen = (isOpen) => {
        menu.classList.toggle('hidden', !isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
    };

    toggle.addEventListener('click', () => setOpen(menu.classList.contains('hidden')));
    menu.addEventListener('click', () => setOpen(false));

    document.addEventListener('click', (event) => {
        if (!dropdown.contains(event.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
});

const tabButtons = document.querySelectorAll('.tab-btn');
const tabContents = document.querySelectorAll('.tab-content');

tabButtons.forEach((button) => {
    button.addEventListener('click', () => {
        tabButtons.forEach((tab) => {
            tab.classList.remove('bg-brand', 'text-white', 'shadow-md');
            tab.classList.add('text-slate-600', 'hover:bg-slate-50');
        });
        tabContents.forEach((content) => content.classList.remove('active'));

        button.classList.remove('text-slate-600', 'hover:bg-slate-50');
        button.classList.add('bg-brand', 'text-white', 'shadow-md');

        document.getElementById(button.dataset.target).classList.add('active');
    });
});

const navLinks = document.querySelectorAll('[data-nav-link]');

const sectionObserver = new IntersectionObserver(
    (entries) => {
        entries
            .filter((entry) => entry.isIntersecting)
            .forEach((entry) => {
                navLinks.forEach((link) => {
                    const isActive = link.getAttribute('href') === `#${entry.target.id}`;

                    link.classList.toggle('text-brand', isActive);
                    link.classList.toggle('text-slate-600', !isActive);
                });
            });
    },
    { rootMargin: '-45% 0px -50% 0px' },
);

document.querySelectorAll('section[id]').forEach((section) => sectionObserver.observe(section));

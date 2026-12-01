import './bootstrap';
import Alpine from 'alpinejs';
import { createIcons, Heart, Menu, X, HandHeart, ShieldCheck, Accessibility, Users, BookOpen, Globe2, Search, Check, Mail, MapPin, Phone, CircleHelp, Sparkles, Quote, CalendarDays, Filter, Download, Pencil, Trash2, Plus, LayoutDashboard, FolderKanban, ChartNoAxesColumnIncreasing, CreditCard, MessageSquare, Settings, LogOut, Upload, Save, Eye, Clock3, FileText, Image, ListTree } from 'lucide';

Alpine.data('foundationSlider', (slides) => ({
    slides,
    active: 0,
    timer: null,
    init() {
        this.play();
    },
    destroy() {
        this.pause();
    },
    go(index) {
        this.active = (index + this.slides.length) % this.slides.length;
        this.play();
    },
    next() {
        this.go(this.active + 1);
    },
    previous() {
        this.go(this.active - 1);
    },
    pause() {
        if (this.timer !== null) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    },
    play() {
        this.pause();
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        this.timer = window.setInterval(() => {
            this.active = (this.active + 1) % this.slides.length;
        }, 7000);
    },
}));

window.Alpine = Alpine;
Alpine.start();
createIcons({ icons: { Heart, Menu, X, HandHeart, ShieldCheck, Accessibility, Users, BookOpen, Globe2, Search, Check, Mail, MapPin, Phone, CircleHelp, Sparkles, Quote, CalendarDays, Filter, Download, Pencil, Trash2, Plus, LayoutDashboard, FolderKanban, ChartNoAxesColumnIncreasing, CreditCard, MessageSquare, Settings, LogOut, Upload, Save, Eye, Clock3, FileText, Image, ListTree } });

window.foundationConsent = {
    granted: localStorage.getItem('renel-analytics-consent') === 'accepted',
    accept() {
        localStorage.setItem('renel-analytics-consent', 'accepted');
        this.granted = true;
        window.location.reload();
    },
    reject() {
        localStorage.setItem('renel-analytics-consent', 'rejected');
        this.granted = false;
    },
};

document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-analytics-event]');
    if (link && window.gtag && window.foundationConsent.granted) window.gtag('event', link.dataset.analyticsEvent);
});

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!form.matches('[data-recaptcha]') || form.dataset.recaptchaSubmitting === 'true') return;

    const siteKey = form.dataset.recaptcha;
    if (!window.grecaptcha) return;

    event.preventDefault();
    form.dataset.recaptchaSubmitting = 'true';
    window.grecaptcha.ready(() => {
        window.grecaptcha.execute(siteKey, { action: form.dataset.recaptchaAction || 'submit' }).then((token) => {
            let field = form.querySelector('input[name="g-recaptcha-response"]');
            if (!field) {
                field = document.createElement('input');
                field.type = 'hidden';
                field.name = 'g-recaptcha-response';
                form.appendChild(field);
            }
            field.value = token;
            form.removeAttribute('data-recaptcha-submitting');
            form.submit();
        });
    });
});

if (window.foundationConsent.granted && document.documentElement.dataset.gaId) {
    const id = document.documentElement.dataset.gaId;
    const script = document.createElement('script');
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(id)}`;
    document.head.appendChild(script);
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', id, { anonymize_ip: true });
    const successEvent = document.querySelector('meta[name="foundation-event"]')?.content;
    if (successEvent) window.gtag('event', successEvent);
    const verifiedDonation = document.querySelector('[data-verified-donation]');
    if (verifiedDonation && !sessionStorage.getItem(`renel-donation-${verifiedDonation.dataset.verifiedDonation}`)) {
        window.gtag('event', 'donation_completed', { transaction_id: verifiedDonation.dataset.verifiedDonation, value: Number(verifiedDonation.dataset.amount), currency: verifiedDonation.dataset.currency });
        sessionStorage.setItem(`renel-donation-${verifiedDonation.dataset.verifiedDonation}`, 'sent');
    }
}

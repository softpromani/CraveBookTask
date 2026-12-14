import { BookOpen, Megaphone, CreditCard, CalendarCheck, UserCog } from 'lucide-vue-next';

export const AUTHOR_NAV_LINKS = [
    { to: '/author/books', label: 'My Books', icon: BookOpen },
    { to: '/author/promotions', label: 'Promotions', icon: Megaphone },
    { to: '/author/checkout', label: 'Checkout', icon: CreditCard },
    { to: '/author/my-promotions', label: 'My Promotions', icon: CalendarCheck },
    { to: '/profile', label: 'Profile', icon: UserCog },
];

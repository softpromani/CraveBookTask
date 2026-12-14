import { Users, Receipt, MessageSquare, Mail, UserCog } from 'lucide-vue-next';

export const ADMIN_NAV_LINKS = [
    { to: '/admin/authors', label: 'Authors', icon: Users },
    { to: '/admin/orders', label: 'Orders', icon: Receipt },
    { to: '/admin/inquiries', label: 'Contact Inquiries', icon: MessageSquare },
    { to: '/admin/subscribers', label: 'Newsletter Subscribers', icon: Mail },
    { to: '/profile', label: 'Profile', icon: UserCog },
];

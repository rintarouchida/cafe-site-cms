<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Coffee,
    Image,
    Images,
    LayoutGrid,
    Mail,
    Newspaper,
    Store,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes/admin';
import { index as contactsIndex } from '@/routes/admin/contacts';
import { index as galleryIndex } from '@/routes/admin/gallery';
import { index as mediaIndex } from '@/routes/admin/media';
import { index as menuIndex } from '@/routes/admin/menu';
import { index as postsIndex } from '@/routes/admin/posts';
import { edit } from '@/routes/admin/shop';
import { index as usersIndex } from '@/routes/admin/users';
import type { NavItem } from '@/types';

const page = usePage();

const mainNavItems = computed<NavItem[]>(() => [
    { title: 'ホーム', href: dashboard(), icon: LayoutGrid },
    { title: '問い合わせ', href: contactsIndex(), icon: Mail },
    { title: 'お知らせ', href: postsIndex(), icon: Newspaper },
    { title: 'メニュー', href: menuIndex(), icon: Coffee },
    { title: 'ギャラリー', href: galleryIndex(), icon: Images },
    { title: '画像', href: mediaIndex(), icon: Image },
    ...(page.props.auth.can.manageShop
        ? [{ title: '店舗情報', href: edit(), icon: Store }]
        : []),
    ...(page.props.auth.can.manageUsers
        ? [{ title: 'スタッフ', href: usersIndex(), icon: Users }]
        : []),
]);
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>

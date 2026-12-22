<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { IconChevronDown, IconStack2 } from '@tabler/icons-vue';
import { computed } from 'vue';

import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { create as createBulkPosts } from '@/routes/app/posts/bulk';

/** The arrow next to "New post": the way to create many posts at once. */
const props = withDefaults(
    defineProps<{
        socialAccountIds?: string[];
    }>(),
    { socialAccountIds: () => [] },
);

const bulkUrl = computed(() =>
    createBulkPosts.url({ query: { channels: props.socialAccountIds } }),
);
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <Button
                variant="outline"
                class="w-7 px-0"
                :aria-label="$t('bulk_posts.more_options')"
                data-testid="new-post-menu"
            >
                <IconChevronDown class="size-4" />
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end" data-testid="new-post-menu-content">
            <DropdownMenuItem as-child>
                <Link :href="bulkUrl" data-testid="new-bulk-posts">
                    <IconStack2 class="size-4" />
                    {{ $t('bulk_posts.title') }}
                </Link>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>

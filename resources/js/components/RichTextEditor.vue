<script setup lang="ts">
import {
    Bold,
    Heading2,
    Heading3,
    Link as LinkIcon,
    List,
    ListOrdered,
    Quote,
    Redo2,
    Undo2,
} from '@lucide/vue';
import StarterKit from '@tiptap/starter-kit';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import { computed, nextTick, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const props = defineProps<{ labelledby: string }>();
const model = defineModel<string>({ required: true });

// サーバー側の PostBodySanitizer で許可している装飾だけを使えるようにする
const editor = useEditor({
    content: model.value,
    extensions: [
        StarterKit.configure({
            heading: { levels: [2, 3] },
            link: {
                openOnClick: false,
                defaultProtocol: 'https',
                protocols: ['http', 'https', 'mailto', 'tel'],
            },
            italic: false,
            strike: false,
            underline: false,
            code: false,
            codeBlock: false,
            horizontalRule: false,
        }),
    ],
    editorProps: {
        attributes: {
            class: 'post-body min-h-64 px-4 py-3 outline-none',
            role: 'textbox',
            'aria-multiline': 'true',
            'aria-labelledby': props.labelledby,
        },
    },
    onUpdate: ({ editor }) => (model.value = editor.getHTML()),
});

const chain = () => editor.value!.chain().focus();

const tools = computed(() => {
    const active = (name: string, attributes?: object) =>
        editor.value?.isActive(name, attributes) ?? false;

    return [
        {
            label: '大見出し',
            icon: Heading2,
            active: active('heading', { level: 2 }),
            run: () => chain().toggleHeading({ level: 2 }).run(),
        },
        {
            label: '小見出し',
            icon: Heading3,
            active: active('heading', { level: 3 }),
            run: () => chain().toggleHeading({ level: 3 }).run(),
        },
        {
            label: '太字',
            icon: Bold,
            active: active('bold'),
            run: () => chain().toggleBold().run(),
        },
        {
            label: '箇条書き',
            icon: List,
            active: active('bulletList'),
            run: () => chain().toggleBulletList().run(),
        },
        {
            label: '番号付きリスト',
            icon: ListOrdered,
            active: active('orderedList'),
            run: () => chain().toggleOrderedList().run(),
        },
        {
            label: '引用',
            icon: Quote,
            active: active('blockquote'),
            run: () => chain().toggleBlockquote().run(),
        },
        {
            label: 'リンク',
            icon: LinkIcon,
            active: active('link'),
            run: () => openLink(),
        },
    ];
});

const linkOpen = ref(false);
const linkUrl = ref('');
const linkError = ref('');

const openLink = async () => {
    linkUrl.value = editor.value?.getAttributes('link').href ?? '';
    linkError.value = '';
    linkOpen.value = !linkOpen.value;
    await nextTick();
    document.getElementById('editor-link')?.focus();
};

const applyLink = () => {
    let href = linkUrl.value.trim();

    if (href === '') {
        chain().extendMarkRange('link').unsetLink().run();
        linkOpen.value = false;

        return;
    }

    if (!/^(https?:\/\/|mailto:|tel:)/i.test(href)) {
        if (/^[a-z][a-z0-9+.-]*:/i.test(href) || href.startsWith('/')) {
            linkError.value =
                'https:// から始まるURL、mailto:、tel: のいずれかを入力してください。';

            return;
        }

        href = `https://${href}`;
    }

    const command = chain().extendMarkRange('link');

    // 文字を選んでいないときは、URLそのものを本文に入れる
    if (
        editor.value!.state.selection.empty &&
        !editor.value!.isActive('link')
    ) {
        command
            .insertContent({
                type: 'text',
                text: href,
                marks: [{ type: 'link', attrs: { href } }],
            })
            .run();
    } else {
        command.setLink({ href }).run();
    }

    linkOpen.value = false;
};
</script>

<template>
    <div
        class="rounded-md border border-input focus-within:border-ring focus-within:ring-[3px] focus-within:ring-ring/50"
    >
        <div
            class="flex flex-wrap gap-1 border-b p-1"
            role="group"
            aria-label="本文の装飾"
        >
            <Button
                v-for="tool in tools"
                :key="tool.label"
                type="button"
                size="icon"
                :variant="tool.active ? 'secondary' : 'ghost'"
                :aria-label="tool.label"
                :aria-pressed="tool.active"
                :title="tool.label"
                @click="tool.run"
            >
                <component :is="tool.icon" />
            </Button>
            <Button
                type="button"
                size="icon"
                variant="ghost"
                aria-label="元に戻す"
                title="元に戻す"
                :disabled="!editor?.can().undo()"
                @click="chain().undo().run()"
            >
                <Undo2 />
            </Button>
            <Button
                type="button"
                size="icon"
                variant="ghost"
                aria-label="やり直す"
                title="やり直す"
                :disabled="!editor?.can().redo()"
                @click="chain().redo().run()"
            >
                <Redo2 />
            </Button>
        </div>
        <div v-if="linkOpen" class="grid gap-2 border-b p-3">
            <Label for="editor-link"
                >リンク先(空にするとリンクを外します)</Label
            >
            <div class="flex gap-2">
                <Input
                    id="editor-link"
                    v-model="linkUrl"
                    placeholder="https://example.com"
                    @keydown.enter.prevent="applyLink"
                    @keydown.esc.prevent="linkOpen = false"
                />
                <Button type="button" variant="outline" @click="applyLink"
                    >決定</Button
                >
            </div>
            <InputError :message="linkError" />
        </div>
        <EditorContent :editor="editor" />
    </div>
</template>

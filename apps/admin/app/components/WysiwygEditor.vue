<template>
  <div class="wysiwyg-editor">
    <!-- Toolbar -->
    <div v-if="editor" class="editor-toolbar">
      <div class="toolbar-group">
        <button
          :class="{ 'is-active': editor.isActive('bold') }"
          type="button"
          title="Bold"
          @click="editor.chain().focus().toggleBold().run()"
        >
          <Icon name="i-lucide-bold" class="w-4 h-4" />
        </button>
        <button
          :class="{ 'is-active': editor.isActive('italic') }"
          type="button"
          title="Italic"
          @click="editor.chain().focus().toggleItalic().run()"
        >
          <Icon name="i-lucide-italic" class="w-4 h-4" />
        </button>
        <button
          :class="{ 'is-active': editor.isActive('strike') }"
          type="button"
          title="Strikethrough"
          @click="editor.chain().focus().toggleStrike().run()"
        >
          <Icon name="i-lucide-strikethrough" class="w-4 h-4" />
        </button>
      </div>

      <div class="toolbar-divider"></div>

      <div class="toolbar-group">
        <button
          :class="{ 'is-active': editor.isActive('heading', { level: 1 }) }"
          type="button"
          title="Heading 1"
          @click="editor.chain().focus().toggleHeading({ level: 1 }).run()"
        >
          <Icon name="i-lucide-heading-1" class="w-4 h-4" />
        </button>
        <button
          :class="{ 'is-active': editor.isActive('heading', { level: 2 }) }"
          type="button"
          title="Heading 2"
          @click="editor.chain().focus().toggleHeading({ level: 2 }).run()"
        >
          <Icon name="i-lucide-heading-2" class="w-4 h-4" />
        </button>
        <button
          :class="{ 'is-active': editor.isActive('heading', { level: 3 }) }"
          type="button"
          title="Heading 3"
          @click="editor.chain().focus().toggleHeading({ level: 3 }).run()"
        >
          <Icon name="i-lucide-heading-3" class="w-4 h-4" />
        </button>
        <button
          :class="{ 'is-active': editor.isActive('paragraph') }"
          type="button"
          title="Paragraph"
          @click="editor.chain().focus().setParagraph().run()"
        >
          <Icon name="i-lucide-pilcrow" class="w-4 h-4" />
        </button>
      </div>

      <div class="toolbar-divider"></div>

      <div class="toolbar-group">
        <button
          :class="{ 'is-active': editor.isActive('bulletList') }"
          type="button"
          title="Bullet List"
          @click="editor.chain().focus().toggleBulletList().run()"
        >
          <Icon name="i-lucide-list" class="w-4 h-4" />
        </button>
        <button
          :class="{ 'is-active': editor.isActive('orderedList') }"
          type="button"
          title="Numbered List"
          @click="editor.chain().focus().toggleOrderedList().run()"
        >
          <Icon name="i-lucide-list-ordered" class="w-4 h-4" />
        </button>
        <button
          :class="{ 'is-active': editor.isActive('blockquote') }"
          type="button"
          title="Quote"
          @click="editor.chain().focus().toggleBlockquote().run()"
        >
          <Icon name="i-lucide-quote" class="w-4 h-4" />
        </button>
      </div>

      <div class="toolbar-divider"></div>

      <div class="toolbar-group">
        <button :class="{ 'is-active': editor.isActive('link') }" type="button" title="Add Link" @click="setLink">
          <Icon name="i-lucide-link" class="w-4 h-4" />
        </button>
        <button
          :disabled="!editor.isActive('link')"
          type="button"
          title="Remove Link"
          @click="editor.chain().focus().unsetLink().run()"
        >
          <Icon name="i-lucide-unlink" class="w-4 h-4" />
        </button>
      </div>

      <div class="toolbar-divider"></div>

      <div class="toolbar-group">
        <button type="button" title="Horizontal Rule" @click="editor.chain().focus().setHorizontalRule().run()">
          <Icon name="i-lucide-minus" class="w-4 h-4" />
        </button>
        <button type="button" title="Line Break" @click="editor.chain().focus().setHardBreak().run()">
          <Icon name="i-lucide-corner-down-left" class="w-4 h-4" />
        </button>
      </div>

      <div class="toolbar-divider"></div>

      <div class="toolbar-group">
        <button
          :disabled="!editor.can().undo()"
          type="button"
          title="Undo"
          @click="editor.chain().focus().undo().run()"
        >
          <Icon name="i-lucide-undo" class="w-4 h-4" />
        </button>
        <button
          :disabled="!editor.can().redo()"
          type="button"
          title="Redo"
          @click="editor.chain().focus().redo().run()"
        >
          <Icon name="i-lucide-redo" class="w-4 h-4" />
        </button>
      </div>
    </div>

    <!-- Editor -->
    <EditorContent :editor="editor" class="editor-content" />

    <!-- Character count -->
    <div v-if="editor" class="editor-footer">
      <span class="character-count"> {{ editor.storage.characterCount.characters() }} characters </span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useEditor, EditorContent } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Link from '@tiptap/extension-link';
import Placeholder from '@tiptap/extension-placeholder';
import CharacterCount from '@tiptap/extension-character-count';

interface Props {
  modelValue: string;
  placeholder?: string;
  editable?: boolean;
}

interface Emits {
  (e: 'update:modelValue', value: string): void;
}

const props = withDefaults(defineProps<Props>(), {
  placeholder: 'Start writing...',
  editable: true,
});

const emit = defineEmits<Emits>();

const editor = useEditor({
  extensions: [
    StarterKit,
    Link.configure({
      openOnClick: false,
      HTMLAttributes: {
        class: 'text-blue-600 underline',
      },
    }),
    Placeholder.configure({
      placeholder: props.placeholder,
    }),
    CharacterCount,
  ],
  content: props.modelValue,
  editable: props.editable,
  onUpdate: ({ editor }) => {
    emit('update:modelValue', editor.getHTML());
  },
});

// Watch for external changes to modelValue
watch(
  () => props.modelValue,
  (value) => {
    if (editor.value && value !== editor.value.getHTML()) {
      editor.value.commands.setContent(value, false);
    }
  },
);

// Watch for editable changes
watch(
  () => props.editable,
  (value) => {
    if (editor.value) {
      editor.value.setEditable(value);
    }
  },
);

const setLink = () => {
  const previousUrl = editor.value?.getAttributes('link').href;
  const url = window.prompt('URL', previousUrl);

  // cancelled
  if (url === null) {
    return;
  }

  // empty
  if (url === '') {
    editor.value?.chain().focus().extendMarkRange('link').unsetLink().run();
    return;
  }

  // update link
  editor.value?.chain().focus().extendMarkRange('link').setLink({ href: url }).run();
};

onBeforeUnmount(() => {
  editor.value?.destroy();
});
</script>

<style scoped>
.wysiwyg-editor {
  border: 1px solid rgb(209 213 219);
  border-radius: 0.5rem;
  overflow: hidden;
  background-color: white;
}

:root.dark .wysiwyg-editor {
  border-color: rgb(75 85 99);
  background-color: rgb(55 65 81);
}

.editor-toolbar {
  display: flex;
  align-items: center;
  gap: 0.25rem;
  padding: 0.5rem;
  border-bottom: 1px solid rgb(229 231 235);
  background-color: rgb(249 250 251);
  flex-wrap: wrap;
}

:root.dark .editor-toolbar {
  border-bottom-color: rgb(75 85 99);
  background-color: rgb(55 65 81);
}

.toolbar-group {
  display: flex;
  align-items: center;
  gap: 0.125rem;
}

.toolbar-divider {
  width: 1px;
  height: 1.5rem;
  background-color: rgb(209 213 219);
  margin: 0 0.25rem;
}

:root.dark .toolbar-divider {
  background-color: rgb(75 85 99);
}

.editor-toolbar button {
  padding: 0.5rem;
  border-radius: 0.25rem;
  transition: background-color 0.2s;
  color: rgb(31 41 55);
}

:root.dark .editor-toolbar button {
  color: rgb(209 213 219);
}

.editor-toolbar button:hover {
  background-color: rgb(229 231 235);
}

:root.dark .editor-toolbar button:hover {
  background-color: rgb(75 85 99);
}

.editor-toolbar button:disabled {
  opacity: 0.3;
  cursor: not-allowed;
}

.editor-toolbar button.is-active {
  background-color: rgb(59 130 246);
  color: white;
}

.editor-content {
  padding: 1rem;
  min-height: 300px;
  max-height: 600px;
  overflow-y: auto;
}

.editor-footer {
  padding: 0.5rem 1rem;
  border-top: 1px solid rgb(229 231 235);
  background-color: rgb(249 250 251);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

:root.dark .editor-footer {
  border-top-color: rgb(75 85 99);
  background-color: rgb(55 65 81);
}

.character-count {
  font-size: 0.75rem;
  color: rgb(107 114 128);
}

:deep(.ProseMirror) {
  outline: none;
  color: rgb(31 41 55);
}

:root.dark :deep(.ProseMirror) {
  color: rgb(229 231 235);
}

:deep(.ProseMirror p.is-editor-empty:first-child::before) {
  color: rgb(156 163 175);
  content: attr(data-placeholder);
  float: left;
  pointer-events: none;
  height: 0;
}

:deep(.ProseMirror h1) {
  font-size: 1.875rem;
  font-weight: 700;
  margin-bottom: 1rem;
  margin-top: 1.5rem;
}

:deep(.ProseMirror h2) {
  font-size: 1.5rem;
  font-weight: 700;
  margin-bottom: 0.75rem;
  margin-top: 1.25rem;
}

:deep(.ProseMirror h3) {
  font-size: 1.25rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  margin-top: 1rem;
}

:deep(.ProseMirror p) {
  margin-bottom: 1rem;
  color: rgb(31 41 55);
}

:root.dark :deep(.ProseMirror p) {
  color: rgb(229 231 235);
}

:deep(.ProseMirror ul) {
  list-style-type: disc;
  margin-left: 1.5rem;
  margin-bottom: 1rem;
  color: rgb(31 41 55);
}

:root.dark :deep(.ProseMirror ul) {
  color: rgb(229 231 235);
}

:deep(.ProseMirror ol) {
  list-style-type: decimal;
  margin-left: 1.5rem;
  margin-bottom: 1rem;
  color: rgb(31 41 55);
}

:root.dark :deep(.ProseMirror ol) {
  color: rgb(229 231 235);
}

:deep(.ProseMirror blockquote) {
  border-left: 4px solid rgb(209 213 219);
  padding-left: 1rem;
  font-style: italic;
  margin: 1rem 0;
}

:deep(.ProseMirror code) {
  background-color: rgb(243 244 246);
  padding: 0.125rem 0.25rem;
  border-radius: 0.25rem;
  font-size: 0.875rem;
  font-family: monospace;
}

:deep(.ProseMirror pre) {
  background-color: rgb(17 24 39);
  color: rgb(243 244 246);
  padding: 1rem;
  border-radius: 0.5rem;
  overflow-x: auto;
  margin-bottom: 1rem;
}

:deep(.ProseMirror pre code) {
  background-color: transparent;
  padding: 0;
}

:deep(.ProseMirror a) {
  color: rgb(37 99 235);
  text-decoration: underline;
}

:deep(.ProseMirror hr) {
  margin: 1.5rem 0;
  border-top: 1px solid rgb(209 213 219);
}

:deep(.ProseMirror strong) {
  font-weight: 700;
}

:deep(.ProseMirror em) {
  font-style: italic;
}

:deep(.ProseMirror s) {
  text-decoration: line-through;
}
</style>

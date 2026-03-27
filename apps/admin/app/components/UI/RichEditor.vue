<template>
  <div
    :class="[
      'rounded-lg border bg-white dark:bg-gray-800 transition-all',
      isFocused ? 'border-blue-500 ring-2 ring-blue-500/20' : 'border-gray-300 dark:border-gray-600',
    ]"
  >
    <!-- Toolbar -->
    <div
      v-if="showToolbar && editor"
      class="border-b border-gray-200 dark:border-gray-700 p-3 bg-gray-50 dark:bg-gray-900/50 rounded-t-lg"
    >
      <div class="flex flex-wrap items-center gap-1">
        <!-- Text style -->
        <button
          type="button"
          :class="[
            'p-2 rounded-lg text-sm font-medium transition-colors disabled:opacity-40 disabled:cursor-not-allowed',
            editor.isActive('bold')
              ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white',
          ]"
          title="Félkövér (Ctrl+B)"
          @click="editor.chain().focus().toggleBold().run()"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 4h8a4 4 0 014 4 4 4 0 01-4 4H6z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12h9a4 4 0 014 4 4 4 0 01-4 4H6z" />
          </svg>
        </button>

        <button
          type="button"
          :class="[
            'p-2 rounded-lg text-sm font-medium transition-colors',
            editor.isActive('italic')
              ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white',
          ]"
          title="Dőlt (Ctrl+I)"
          @click="editor.chain().focus().toggleItalic().run()"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="19" y1="4" x2="10" y2="4"></line>
            <line x1="14" y1="20" x2="5" y2="20"></line>
            <line x1="15" y1="4" x2="9" y2="20"></line>
          </svg>
        </button>

        <button
          type="button"
          :class="[
            'p-2 rounded-lg text-sm font-medium transition-colors',
            editor.isActive('strike')
              ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white',
          ]"
          title="Áthúzott"
          @click="editor.chain().focus().toggleStrike().run()"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="4" y1="12" x2="20" y2="12"></line>
            <path
              d="M17.5 7.5c0-2-1.5-3.5-4-3.5h-5c-2 0-4 1.5-4 3.5s1.5 3.5 4 3.5h5c2.5 0 4 1.5 4 3.5s-1.5 3.5-4 3.5h-5c-2.5 0-4-1.5-4-3.5"
            ></path>
          </svg>
        </button>

        <div class="w-px h-6 bg-gray-300 dark:bg-gray-600 mx-1"></div>

        <!-- Headings -->
        <button
          type="button"
          :class="[
            'p-2 rounded-lg text-sm font-medium transition-colors',
            editor.isActive('heading', { level: 1 })
              ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white',
          ]"
          title="Főcím"
          @click="editor.chain().focus().toggleHeading({ level: 1 }).run()"
        >
          H1
        </button>

        <button
          type="button"
          :class="[
            'p-2 rounded-lg text-sm font-medium transition-colors',
            editor.isActive('heading', { level: 2 })
              ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white',
          ]"
          title="Alcím"
          @click="editor.chain().focus().toggleHeading({ level: 2 }).run()"
        >
          H2
        </button>

        <button
          type="button"
          :class="[
            'p-2 rounded-lg text-sm font-medium transition-colors',
            editor.isActive('heading', { level: 3 })
              ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white',
          ]"
          title="Kisebb cím"
          @click="editor.chain().focus().toggleHeading({ level: 3 }).run()"
        >
          H3
        </button>

        <div class="w-px h-6 bg-gray-300 dark:bg-gray-600 mx-1"></div>

        <!-- Lists -->
        <button
          type="button"
          :class="[
            'p-2 rounded-lg text-sm font-medium transition-colors',
            editor.isActive('bulletList')
              ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white',
          ]"
          title="Felsorolás"
          @click="editor.chain().focus().toggleBulletList().run()"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="9" y1="6" x2="20" y2="6"></line>
            <line x1="9" y1="12" x2="20" y2="12"></line>
            <line x1="9" y1="18" x2="20" y2="18"></line>
            <circle cx="5" cy="6" r="1" fill="currentColor"></circle>
            <circle cx="5" cy="12" r="1" fill="currentColor"></circle>
            <circle cx="5" cy="18" r="1" fill="currentColor"></circle>
          </svg>
        </button>

        <button
          type="button"
          :class="[
            'p-2 rounded-lg text-sm font-medium transition-colors',
            editor.isActive('orderedList')
              ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white',
          ]"
          title="Számozott lista"
          @click="editor.chain().focus().toggleOrderedList().run()"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="10" y1="6" x2="21" y2="6"></line>
            <line x1="10" y1="12" x2="21" y2="12"></line>
            <line x1="10" y1="18" x2="21" y2="18"></line>
            <text x="3" y="7" font-size="6" fill="currentColor">1</text>
            <text x="3" y="13" font-size="6" fill="currentColor">2</text>
            <text x="3" y="19" font-size="6" fill="currentColor">3</text>
          </svg>
        </button>

        <div class="w-px h-6 bg-gray-300 dark:bg-gray-600 mx-1"></div>

        <!-- Quote & Code -->
        <button
          type="button"
          :class="[
            'p-2 rounded-lg text-sm font-medium transition-colors',
            editor.isActive('blockquote')
              ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white',
          ]"
          title="Idézet"
          @click="editor.chain().focus().toggleBlockquote().run()"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M10 11h-4a1 1 0 01-1-1v-3a1 1 0 011-1h3a1 1 0 011 1v6c0 2.667-1.333 4.333-4 5"></path>
            <path d="M19 11h-4a1 1 0 01-1-1v-3a1 1 0 011-1h3a1 1 0 011 1v6c0 2.667-1.333 4.333-4 5"></path>
          </svg>
        </button>

        <button
          type="button"
          :class="[
            'p-2 rounded-lg text-sm font-medium transition-colors',
            editor.isActive('codeBlock')
              ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white',
          ]"
          title="Kódblokk"
          @click="editor.chain().focus().toggleCodeBlock().run()"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="16 18 22 12 16 6"></polyline>
            <polyline points="8 6 2 12 8 18"></polyline>
          </svg>
        </button>

        <div class="w-px h-6 bg-gray-300 dark:bg-gray-600 mx-1"></div>

        <!-- Link -->
        <button
          type="button"
          :class="[
            'p-2 rounded-lg text-sm font-medium transition-colors',
            editor.isActive('link')
              ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400'
              : 'text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white',
          ]"
          title="Link"
          @click="setLink"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"></path>
            <path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"></path>
          </svg>
        </button>

        <!-- Image -->
        <button
          type="button"
          class="p-2 rounded-lg text-sm font-medium transition-colors text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white"
          title="Kép beszúrása"
          @click="addImage"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
            <circle cx="8.5" cy="8.5" r="1.5"></circle>
            <polyline points="21 15 16 10 5 21"></polyline>
          </svg>
        </button>

        <div class="w-px h-6 bg-gray-300 dark:bg-gray-600 mx-1"></div>

        <!-- Undo/Redo -->
        <button
          type="button"
          :disabled="!editor.can().undo()"
          class="p-2 rounded-lg text-sm font-medium transition-colors text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white disabled:opacity-40 disabled:cursor-not-allowed"
          title="Visszavonás (Ctrl+Z)"
          @click="editor.chain().focus().undo().run()"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 10h10a8 8 0 018 8v2M3 10l6 6M3 10l6-6"></path>
          </svg>
        </button>

        <button
          type="button"
          :disabled="!editor.can().redo()"
          class="p-2 rounded-lg text-sm font-medium transition-colors text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white disabled:opacity-40 disabled:cursor-not-allowed"
          title="Mégis (Ctrl+Shift+Z)"
          @click="editor.chain().focus().redo().run()"
        >
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 10h-10a8 8 0 00-8 8v2M21 10l-6 6M21 10l-6-6"></path>
          </svg>
        </button>
      </div>

      <!-- Character count -->
      <div v-if="showCharacterCount && editor" class="text-xs text-gray-400 mt-2">
        {{ editor.storage.characterCount.characters() }} karakter
        <span v-if="maxLength"> / {{ maxLength }}</span>
      </div>
    </div>

    <!-- Editor content -->
    <div class="p-4 editor-content">
      <EditorContent :editor="editor" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { useEditor, EditorContent } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Link from '@tiptap/extension-link';
import Image from '@tiptap/extension-image';
import Placeholder from '@tiptap/extension-placeholder';
import CharacterCount from '@tiptap/extension-character-count';

const props = withDefaults(
  defineProps<{
    modelValue?: string;
    placeholder?: string;
    showToolbar?: boolean;
    showCharacterCount?: boolean;
    maxLength?: number;
    minHeight?: string;
  }>(),
  {
    modelValue: undefined,
    placeholder: undefined,
    showToolbar: false,
    showCharacterCount: false,
    maxLength: undefined,
    minHeight: undefined,
  },
);

const emit = defineEmits<{
  (e: 'update:modelValue', value: string): void;
  (e: 'focus' | 'blur'): void;
}>();

const isFocused = ref(false);

const editor = useEditor({
  content: props.modelValue || '',
  extensions: [
    StarterKit.configure({
      heading: {
        levels: [1, 2, 3],
      },
    }),
    Link.configure({
      openOnClick: false,
      HTMLAttributes: {
        class: 'text-blue-600 hover:text-blue-800 underline',
      },
    }),
    Image.configure({
      HTMLAttributes: {
        class: 'max-w-full h-auto rounded-lg my-4',
      },
    }),
    Placeholder.configure({
      placeholder: props.placeholder || 'Kezdj el írni...',
    }),
    CharacterCount.configure({
      limit: props.maxLength,
    }),
  ],
  editorProps: {
    attributes: {
      class: 'prose prose-lg dark:prose-invert max-w-none focus:outline-none',
      style: props.minHeight ? `min-height: ${props.minHeight}` : 'min-height: 200px',
    },
  },
  onUpdate: ({ editor }) => {
    emit('update:modelValue', editor.getHTML());
  },
  onFocus: () => {
    isFocused.value = true;
    emit('focus');
  },
  onBlur: () => {
    isFocused.value = false;
    emit('blur');
  },
});

// Watch for external changes
watch(
  () => props.modelValue,
  (newValue) => {
    if (editor.value && newValue !== editor.value.getHTML()) {
      editor.value.commands.setContent(newValue || '', false);
    }
  },
);

// Link handling
const setLink = () => {
  if (!editor.value) return;

  const previousUrl = editor.value.getAttributes('link').href;
  const url = window.prompt('URL:', previousUrl);

  if (url === null) {
    return;
  }

  if (url === '') {
    editor.value.chain().focus().extendMarkRange('link').unsetLink().run();
    return;
  }

  editor.value.chain().focus().extendMarkRange('link').setLink({ href: url }).run();
};

// Image handling
const addImage = () => {
  if (!editor.value) return;

  const url = window.prompt('Kép URL:');

  if (url) {
    editor.value.chain().focus().setImage({ src: url }).run();
  }
};

// Cleanup
onBeforeUnmount(() => {
  editor.value?.destroy();
});
</script>

<style>
/* Global styles for editor content - not scoped to avoid Tailwind issues */
.editor-content .ProseMirror {
  outline: none;
}

.editor-content .ProseMirror p.is-editor-empty:first-child::before {
  color: #9ca3af;
  content: attr(data-placeholder);
  float: left;
  height: 0;
  pointer-events: none;
}

.dark .editor-content .ProseMirror p.is-editor-empty:first-child::before {
  color: #6b7280;
}

.editor-content .ProseMirror h1 {
  font-size: 1.875rem;
  font-weight: 700;
  margin-bottom: 1rem;
  color: #111827;
}

.dark .editor-content .ProseMirror h1 {
  color: #f9fafb;
}

.editor-content .ProseMirror h2 {
  font-size: 1.5rem;
  font-weight: 700;
  margin-bottom: 0.75rem;
  color: #111827;
}

.dark .editor-content .ProseMirror h2 {
  color: #f9fafb;
}

.editor-content .ProseMirror h3 {
  font-size: 1.25rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
  color: #111827;
}

.dark .editor-content .ProseMirror h3 {
  color: #f9fafb;
}

.editor-content .ProseMirror p {
  margin-bottom: 1rem;
  color: #374151;
  line-height: 1.75;
}

.dark .editor-content .ProseMirror p {
  color: #d1d5db;
}

.editor-content .ProseMirror ul,
.editor-content .ProseMirror ol {
  margin-bottom: 1rem;
  padding-left: 1.5rem;
}

.editor-content .ProseMirror ul {
  list-style-type: disc;
}

.editor-content .ProseMirror ol {
  list-style-type: decimal;
}

.editor-content .ProseMirror li {
  margin-bottom: 0.25rem;
}

.editor-content .ProseMirror blockquote {
  border-left: 4px solid #d1d5db;
  padding-left: 1rem;
  font-style: italic;
  color: #6b7280;
  margin: 1rem 0;
}

.dark .editor-content .ProseMirror blockquote {
  border-left-color: #4b5563;
  color: #9ca3af;
}

.editor-content .ProseMirror pre {
  background-color: #1f2937;
  color: #f3f4f6;
  border-radius: 0.5rem;
  padding: 1rem;
  margin: 1rem 0;
  overflow-x: auto;
  font-family: ui-monospace, monospace;
  font-size: 0.875rem;
}

.editor-content .ProseMirror code {
  background-color: #f3f4f6;
  padding: 0.125rem 0.375rem;
  border-radius: 0.25rem;
  font-size: 0.875rem;
  font-family: ui-monospace, monospace;
}

.dark .editor-content .ProseMirror code {
  background-color: #374151;
}

.editor-content .ProseMirror pre code {
  background-color: transparent;
  padding: 0;
}

.editor-content .ProseMirror img {
  max-width: 100%;
  height: auto;
  border-radius: 0.5rem;
  margin: 1rem 0;
}

.editor-content .ProseMirror hr {
  border: 0;
  border-top: 1px solid #d1d5db;
  margin: 2rem 0;
}

.dark .editor-content .ProseMirror hr {
  border-top-color: #4b5563;
}

.editor-content .ProseMirror a {
  color: #2563eb;
  text-decoration: underline;
}

.editor-content .ProseMirror a:hover {
  color: #1d4ed8;
}
</style>

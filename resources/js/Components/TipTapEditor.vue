<script setup>
import { useEditor, EditorContent } from '@tiptap/vue-3'
import StarterKit from '@tiptap/starter-kit'
import Image from '@tiptap/extension-image'
import Placeholder from '@tiptap/extension-placeholder'
import axios from 'axios'
import { watch } from 'vue'
import { ListBulletIcon, QueueListIcon, ChatBubbleBottomCenterTextIcon, PhotoIcon } from '@heroicons/vue/24/outline'

const props = defineProps({ modelValue: String })
const emit  = defineEmits(['update:modelValue'])

const editor = useEditor({
  content: props.modelValue || '',
  extensions: [
    StarterKit,
    Image.configure({ inline: false, allowBase64: false }),
    Placeholder.configure({ placeholder: 'Mulai ketik transmisi artikel lu di sini...' }),
  ],
  onUpdate: ({ editor }) => emit('update:modelValue', editor.getHTML()),
  editorProps: {
    attributes: { 
      // Class prose disamakan persis dengan Article/Show.vue biar preview-nya akurat
      class: 'outline-none min-h-[16rem] prose prose-sm max-w-none prose-headings:text-game-text prose-headings:font-bold prose-headings:uppercase prose-headings:tracking-wide prose-p:text-game-text-2 prose-p:leading-relaxed prose-p:font-medium prose-strong:text-game-text prose-strong:font-bold prose-blockquote:border-l-4 prose-blockquote:border-game-yellow prose-blockquote:bg-game-light prose-blockquote:py-2 prose-blockquote:px-4 prose-blockquote:rounded-r-lg prose-blockquote:not-italic prose-blockquote:text-game-text-2 prose-img:rounded-xl prose-img:mx-auto prose-img:border prose-img:border-game-border' 
    }
  }
})

watch(() => props.modelValue, (val) => {
  if (editor.value && editor.value.getHTML() !== val) {
    editor.value.commands.setContent(val || '', false)
  }
})

async function uploadImage() {
  const input = document.createElement('input')
  input.type  = 'file'
  input.accept = 'image/*'
  input.onchange = async () => {
    const file = input.files?.[0]
    if (!file) return
    const fd = new FormData()
    fd.append('image', file)
    try {
      const { data } = await axios.post('/admin/upload-image', fd)
      editor.value?.chain().focus().setImage({ src: data.url }).run()
    } catch (e) {
      alert('Gagal upload gambar')
    }
  }
  input.click()
}
</script>

<template>
  <div class="border border-game-border rounded-xl overflow-hidden shadow-sm bg-white">
    <div class="bg-game-light flex flex-wrap items-center gap-1.5 p-2 border-b border-game-border">
      
      <button type="button" @click="editor?.chain().focus().toggleBold().run()"
        :class="editor?.isActive('bold') ? 'bg-game-dark text-game-yellow shadow-md' : 'text-game-text-2 hover:bg-game-border/40 hover:text-game-text'"
        class="w-8 h-8 flex items-center justify-center rounded-lg font-black transition-all duration-200 active:scale-95" title="Bold">
        B
      </button>

      <button type="button" @click="editor?.chain().focus().toggleItalic().run()"
        :class="editor?.isActive('italic') ? 'bg-game-dark text-game-yellow shadow-md' : 'text-game-text-2 hover:bg-game-border/40 hover:text-game-text'"
        class="w-8 h-8 flex items-center justify-center rounded-lg italic font-bold transition-all duration-200 active:scale-95" title="Italic">
        I
      </button>

      <div class="w-px h-5 bg-game-border mx-1"></div>

      <button type="button" @click="editor?.chain().focus().toggleHeading({ level: 2 }).run()"
        :class="editor?.isActive('heading',{level:2}) ? 'bg-game-dark text-game-yellow shadow-md' : 'text-game-text-2 hover:bg-game-border/40 hover:text-game-text'"
        class="px-2.5 h-8 flex items-center justify-center rounded-lg font-bold text-xs transition-all duration-200 active:scale-95" title="Heading 2">
        H2
      </button>

      <button type="button" @click="editor?.chain().focus().toggleHeading({ level: 3 }).run()"
        :class="editor?.isActive('heading',{level:3}) ? 'bg-game-dark text-game-yellow shadow-md' : 'text-game-text-2 hover:bg-game-border/40 hover:text-game-text'"
        class="px-2.5 h-8 flex items-center justify-center rounded-lg font-bold text-xs transition-all duration-200 active:scale-95" title="Heading 3">
        H3
      </button>

      <div class="w-px h-5 bg-game-border mx-1"></div>

      <button type="button" @click="editor?.chain().focus().toggleBulletList().run()"
        :class="editor?.isActive('bulletList') ? 'bg-game-dark text-game-yellow shadow-md' : 'text-game-text-2 hover:bg-game-border/40 hover:text-game-text'"
        class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-200 active:scale-95" title="Bullet List">
        <ListBulletIcon class="w-4 h-4" />
      </button>

      <button type="button" @click="editor?.chain().focus().toggleOrderedList().run()"
        :class="editor?.isActive('orderedList') ? 'bg-game-dark text-game-yellow shadow-md' : 'text-game-text-2 hover:bg-game-border/40 hover:text-game-text'"
        class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-200 active:scale-95" title="Ordered List">
        <QueueListIcon class="w-4 h-4" />
      </button>

      <button type="button" @click="editor?.chain().focus().toggleBlockquote().run()"
        :class="editor?.isActive('blockquote') ? 'bg-game-dark text-game-yellow shadow-md' : 'text-game-text-2 hover:bg-game-border/40 hover:text-game-text'"
        class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-200 active:scale-95" title="Quote">
        <ChatBubbleBottomCenterTextIcon class="w-4 h-4" />
      </button>

      <div class="w-px h-5 bg-game-border mx-1"></div>

      <button type="button" @click="uploadImage"
        class="flex items-center gap-1.5 px-3 h-8 text-xs font-bold text-game-dark bg-game-yellow border border-game-yellow rounded-lg hover:bg-game-yellow-dark transition-all duration-200 active:scale-95 ml-auto uppercase tracking-wider">
        <PhotoIcon class="w-4 h-4" />
        <span class="hidden sm:inline">Upload Gambar</span>
      </button>

    </div>

    <div class="bg-white p-5">
      <EditorContent :editor="editor" />
    </div>
  </div>
</template>
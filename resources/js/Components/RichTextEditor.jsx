import React, { useEffect } from 'react';
import { EditorContent, useEditor } from '@tiptap/react';
import StarterKit from '@tiptap/starter-kit';
import Underline from '@tiptap/extension-underline';
import TextAlign from '@tiptap/extension-text-align';
import Link from '@tiptap/extension-link';

function toInitialHtml(raw) {
    const str = String(raw || '').trim();
    if (!str) return '';
    if (/<[a-z][\s\S]*>/i.test(str)) {
        return str;
    }
    const escapeHtml = (text) =>
        text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    return str
        .split(/\r?\n\r?\n/)
        .map((p) => p.trim())
        .filter(Boolean)
        .map((p) => `<p>${escapeHtml(p).replace(/\r?\n/g, '<br>')}</p>`)
        .join('');
}

function isSafeUrl(url) {
    const trimmed = String(url || '').trim();
    return /^(https?:\/\/|mailto:|tel:|\/(?!\/))/i.test(trimmed);
}

export default function RichTextEditor({ value = '', onChange, invalid = false, id = 'richTextEditor' }) {
    const editor = useEditor({
        extensions: [
            StarterKit.configure({
                heading: { levels: [2, 3] },
            }),
            Underline,
            TextAlign.configure({
                types: ['heading', 'paragraph'],
            }),
            Link.configure({
                openOnClick: false,
                autolink: true,
                HTMLAttributes: {
                    rel: 'noopener noreferrer',
                    target: '_blank',
                },
            }),
        ],
        content: toInitialHtml(value),
        editorProps: {
            attributes: {
                id,
                class: 'bpd-rte-content',
                role: 'textbox',
                'aria-multiline': 'true',
            },
        },
        onUpdate: ({ editor: ed }) => {
            onChange?.(ed.getHTML());
        },
    });

    useEffect(() => {
        if (!editor) return;
        const current = editor.getHTML();
        const incoming = toInitialHtml(value);
        if (!editor.isFocused && incoming !== current && value === '') {
            editor.commands.setContent('', false);
        }
    }, [editor, value]);

    if (!editor) {
        return (
            <div className={`bpd-rte border rounded-2${invalid ? ' is-invalid border-danger' : ''}`}>
                <div className="p-3 small text-muted">Memuat editor...</div>
            </div>
        );
    }

    const setLink = () => {
        const previousUrl = editor.getAttributes('link').href || '';
        const input = window.prompt('Masukkan URL tautan (https://..., mailto:..., atau /path):', previousUrl);
        if (input === null) return;
        const trimmed = input.trim();
        if (trimmed === '') {
            editor.chain().focus().extendMarkRange('link').unsetLink().run();
            return;
        }
        if (!isSafeUrl(trimmed)) {
            window.alert('URL harus diawali http://, https://, mailto:, tel:, atau /.');
            return;
        }
        editor.chain().focus().extendMarkRange('link').setLink({ href: trimmed }).run();
    };

    const btnClass = (active) => `btn btn-sm bpd-rte-btn${active ? ' active' : ''}`;

    return (
        <div className={`bpd-rte border rounded-2${invalid ? ' is-invalid border-danger' : ''}`}>
            <div className="bpd-rte-toolbar d-flex flex-wrap align-items-center gap-1 p-2 border-bottom bg-light" role="toolbar" aria-label="Toolbar pemformatan teks">
                <div className="btn-group btn-group-sm" role="group" aria-label="Gaya teks">
                    <button type="button" className={btnClass(editor.isActive('bold'))} onClick={() => editor.chain().focus().toggleBold().run()} title="Tebal (Bold)" aria-label="Tebal">
                        <i className="bi bi-type-bold" aria-hidden="true" />
                    </button>
                    <button type="button" className={btnClass(editor.isActive('italic'))} onClick={() => editor.chain().focus().toggleItalic().run()} title="Miring (Italic)" aria-label="Miring">
                        <i className="bi bi-type-italic" aria-hidden="true" />
                    </button>
                    <button type="button" className={btnClass(editor.isActive('underline'))} onClick={() => editor.chain().focus().toggleUnderline().run()} title="Garis Bawah (Underline)" aria-label="Garis Bawah">
                        <i className="bi bi-type-underline" aria-hidden="true" />
                    </button>
                </div>

                <div className="btn-group btn-group-sm" role="group" aria-label="Heading">
                    <button type="button" className={btnClass(editor.isActive('heading', { level: 2 }))} onClick={() => editor.chain().focus().toggleHeading({ level: 2 }).run()} title="Heading 2" aria-label="Heading 2">
                        H2
                    </button>
                    <button type="button" className={btnClass(editor.isActive('heading', { level: 3 }))} onClick={() => editor.chain().focus().toggleHeading({ level: 3 }).run()} title="Heading 3" aria-label="Heading 3">
                        H3
                    </button>
                </div>

                <div className="btn-group btn-group-sm" role="group" aria-label="Daftar dan kutipan">
                    <button type="button" className={btnClass(editor.isActive('bulletList'))} onClick={() => editor.chain().focus().toggleBulletList().run()} title="Bullet List" aria-label="Daftar berpoin">
                        <i className="bi bi-list-ul" aria-hidden="true" />
                    </button>
                    <button type="button" className={btnClass(editor.isActive('orderedList'))} onClick={() => editor.chain().focus().toggleOrderedList().run()} title="Numbered List" aria-label="Daftar bernomor">
                        <i className="bi bi-list-ol" aria-hidden="true" />
                    </button>
                    <button type="button" className={btnClass(editor.isActive('blockquote'))} onClick={() => editor.chain().focus().toggleBlockquote().run()} title="Kutipan (Blockquote)" aria-label="Kutipan">
                        <i className="bi bi-quote" aria-hidden="true" />
                    </button>
                </div>

                <div className="btn-group btn-group-sm" role="group" aria-label="Perataan teks">
                    <button type="button" className={btnClass(editor.isActive({ textAlign: 'left' }))} onClick={() => editor.chain().focus().setTextAlign('left').run()} title="Rata Kiri" aria-label="Rata Kiri">
                        <i className="bi bi-text-left" aria-hidden="true" />
                    </button>
                    <button type="button" className={btnClass(editor.isActive({ textAlign: 'center' }))} onClick={() => editor.chain().focus().setTextAlign('center').run()} title="Rata Tengah" aria-label="Rata Tengah">
                        <i className="bi bi-text-center" aria-hidden="true" />
                    </button>
                    <button type="button" className={btnClass(editor.isActive({ textAlign: 'right' }))} onClick={() => editor.chain().focus().setTextAlign('right').run()} title="Rata Kanan" aria-label="Rata Kanan">
                        <i className="bi bi-text-right" aria-hidden="true" />
                    </button>
                    <button type="button" className={btnClass(editor.isActive({ textAlign: 'justify' }))} onClick={() => editor.chain().focus().setTextAlign('justify').run()} title="Rata Kiri-Kanan" aria-label="Rata Kiri-Kanan">
                        <i className="bi bi-justify" aria-hidden="true" />
                    </button>
                </div>

                <div className="btn-group btn-group-sm" role="group" aria-label="Tautan">
                    <button type="button" className={btnClass(editor.isActive('link'))} onClick={setLink} title="Sisipkan / Edit Tautan" aria-label="Tautan">
                        <i className="bi bi-link-45deg" aria-hidden="true" />
                    </button>
                    {editor.isActive('link') && (
                        <button type="button" className="btn btn-sm bpd-rte-btn" onClick={() => editor.chain().focus().unsetLink().run()} title="Hapus Tautan" aria-label="Hapus Tautan">
                            <i className="bi bi-unlink" aria-hidden="true" />
                        </button>
                    )}
                </div>

                <div className="btn-group btn-group-sm ms-auto" role="group" aria-label="Riwayat">
                    <button type="button" className="btn btn-sm bpd-rte-btn" onClick={() => editor.chain().focus().undo().run()} disabled={!editor.can().undo()} title="Undo" aria-label="Undo">
                        <i className="bi bi-arrow-counterclockwise" aria-hidden="true" />
                    </button>
                    <button type="button" className="btn btn-sm bpd-rte-btn" onClick={() => editor.chain().focus().redo().run()} disabled={!editor.can().redo()} title="Redo" aria-label="Redo">
                        <i className="bi bi-arrow-clockwise" aria-hidden="true" />
                    </button>
                </div>
            </div>

            <EditorContent editor={editor} />
        </div>
    );
}

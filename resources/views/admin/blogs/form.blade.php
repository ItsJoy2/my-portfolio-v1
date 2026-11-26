@extends('admin.layouts.app')

@section('title', $blog->exists ? 'Edit blog post' : 'Write a post')

@section('content')
    <div class="mb-8"><a href="{{ route('admin.blogs.index') }}" class="text-sm text-cyan-200 hover:text-white">← Blog posts</a><h1 class="mt-4 text-3xl font-semibold text-white">{{ $blog->exists ? 'Edit blog post' : 'Write a post' }}</h1></div>
    <form id="blog-form" method="POST" enctype="multipart/form-data" action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" class="space-y-6">
        @csrf
        @if ($blog->exists) @method('PUT') @endif
        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">
            <section class="space-y-6 rounded-2xl border border-white/10 bg-slate-900 p-6 sm:p-8">
                <div class="grid gap-5 sm:grid-cols-2">
                    <label class="form-label">Title (English)<input id="blog-title" class="form-input text-xl" name="title" value="{{ old('title', $blog->title) }}" required maxlength="180"></label>
                    <label class="form-label">শিরোনাম (বাংলা)<input class="form-input text-xl" name="title_bn" value="{{ old('title_bn', $blog->title_bn) }}" maxlength="180"></label>
                </div>
                <label class="form-label">Slug <span class="font-normal text-slate-500">Leave blank to generate from title</span><input id="blog-slug" class="form-input" name="slug" value="{{ old('slug', $blog->slug) }}" maxlength="200"></label>
                <div>
                    <p class="mb-2 text-sm font-medium text-slate-200">Article content (English) <span class="font-normal text-slate-500">Rich text, images and PDFs.</span></p>
                    <div class="overflow-hidden rounded-xl border border-white/10 bg-white text-slate-900">
                        <div id="blog-toolbar" class="flex flex-wrap gap-1 border-b border-slate-200">
                            <span class="ql-formats"><select class="ql-header"><option value="1">H1</option><option value="2">H2</option><option value="3">H3</option><option value="4">H4</option><option value="5">H5</option><option value="6">H6</option><option selected value="">Normal</option></select></span>
                            <span class="ql-formats"><button class="ql-bold" type="button" aria-label="Bold"></button><button class="ql-italic" type="button" aria-label="Italic"></button><button class="ql-underline" type="button" aria-label="Underline"></button><button class="ql-strike" type="button" aria-label="Strike-through"></button></span>
                            <span class="ql-formats"><button class="ql-list" value="ordered" type="button" aria-label="Numbered list"></button><button class="ql-list" value="bullet" type="button" aria-label="Bulleted list"></button><button class="ql-blockquote" type="button" aria-label="Quote"></button><button class="ql-code-block" type="button" aria-label="Code block"></button></span>
                            <span class="ql-formats"><button class="ql-link" type="button" aria-label="Add link"></button><button class="ql-image-upload" type="button" aria-label="Upload image">Image</button><button class="ql-pdf-upload" type="button" aria-label="Upload PDF">PDF</button></span>
                            <span class="ql-formats"><button class="ql-image-left" type="button" aria-label="Float image left">Img left</button><button class="ql-image-center" type="button" aria-label="Center image">Img center</button><button class="ql-image-right" type="button" aria-label="Float image right">Img right</button><button class="ql-clean" type="button" aria-label="Clear formatting"></button></span>
                        </div>
                        <div id="blog-editor" class="min-h-96 text-base" aria-label="Blog content editor"></div>
                    </div>
                    <textarea id="blog-content" name="content" class="hidden">{{ old('content', $blog->content) }}</textarea>
                    <p id="editor-status" class="mt-2 text-sm text-rose-300" role="status" aria-live="polite"></p>
                    @error('content')<span class="form-error mt-2">{{ $message }}</span>@enderror
                    <p class="mt-2 text-xs leading-5 text-slate-500">Uploaded images are stored on your public disk. Images and document embeds are sanitized before publishing.</p>
                </div>
                <div>
                    <p class="mb-2 text-sm font-medium text-slate-200">লেখার বিষয়বস্তু (বাংলা) <span class="font-normal text-slate-500">Rich text, image ও PDF যোগ করা যাবে।</span></p>
                    <div class="overflow-hidden rounded-xl border border-white/10 bg-white text-slate-900">
                        <div id="blog-toolbar-bn" class="flex flex-wrap gap-1 border-b border-slate-200">
                            <span class="ql-formats"><select class="ql-header"><option value="1">H1</option><option value="2">H2</option><option value="3">H3</option><option value="4">H4</option><option value="5">H5</option><option value="6">H6</option><option selected value="">Normal</option></select></span>
                            <span class="ql-formats"><button class="ql-bold" type="button" aria-label="Bold"></button><button class="ql-italic" type="button" aria-label="Italic"></button><button class="ql-underline" type="button" aria-label="Underline"></button><button class="ql-strike" type="button" aria-label="Strike-through"></button></span>
                            <span class="ql-formats"><button class="ql-list" value="ordered" type="button" aria-label="Numbered list"></button><button class="ql-list" value="bullet" type="button" aria-label="Bulleted list"></button><button class="ql-blockquote" type="button" aria-label="Quote"></button><button class="ql-code-block" type="button" aria-label="Code block"></button></span>
                            <span class="ql-formats"><button class="ql-link" type="button" aria-label="Add link"></button><button class="ql-image-upload" type="button" aria-label="Upload image">Image</button><button class="ql-pdf-upload" type="button" aria-label="Upload PDF">PDF</button></span>
                            <span class="ql-formats"><button class="ql-image-left" type="button" aria-label="Float image left">Img left</button><button class="ql-image-center" type="button" aria-label="Center image">Img center</button><button class="ql-image-right" type="button" aria-label="Float image right">Img right</button><button class="ql-clean" type="button" aria-label="Clear formatting"></button></span>
                        </div>
                        <div id="blog-editor-bn" class="min-h-96 text-base" aria-label="Bengali blog content editor"></div>
                    </div>
                    <textarea id="blog-content-bn" name="content_bn" class="hidden">{{ old('content_bn', $blog->content_bn) }}</textarea>
                    <p id="editor-status-bn" class="mt-2 text-sm text-rose-300" role="status" aria-live="polite"></p>
                    @error('content_bn')<span class="form-error mt-2">{{ $message }}</span>@enderror
                </div>
            </section>
            <aside class="space-y-6">
                <section class="space-y-5 rounded-2xl border border-white/10 bg-slate-900 p-6">
                    <h2 class="font-semibold text-white">Publish</h2>
                    <label class="form-label">Status
                        <select class="form-input" name="status">
                            <option value="draft" @selected(old('status', $blog->status ?: 'draft') === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $blog->status) === 'published')>Published</option>
                        </select>
                    </label>
                    @if ($blog->thumbnail)<img src="{{ asset('storage/'.$blog->thumbnail) }}" alt="" class="aspect-video w-full rounded-xl object-cover">@endif
                    <label class="form-label">Thumbnail <span class="font-normal text-slate-500">JPG, PNG, or WebP up to 5 MB</span><input class="block w-full text-sm text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-white/10 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-white" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp"></label>
                    <button class="w-full rounded-xl bg-cyan-300 px-5 py-3 font-semibold text-slate-950 hover:bg-cyan-200" type="submit">{{ $blog->exists ? 'Save changes' : 'Save post' }}</button>
                </section>
                <a href="{{ route('admin.blogs.index') }}" class="block text-center text-sm text-slate-400 hover:text-white">Cancel</a>
            </aside>
        </div>
    </form>

    <input id="blog-image-file" type="file" accept="image/jpeg,image/png,image/webp" class="hidden">
    <input id="blog-pdf-file" type="file" accept="application/pdf,.pdf" class="hidden">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let activeEditor;
            let activeStatus;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            function createEditor(editorSelector, toolbarSelector, contentId, statusId, placeholder) {
                const contentField = document.getElementById(contentId);
                const status = document.getElementById(statusId);
                const editor = new Quill(editorSelector, {
                    theme: 'snow',
                    placeholder,
                    modules: {
                        toolbar: {
                            container: toolbarSelector,
                            handlers: {
                                'image-upload': () => {
                                    activeEditor = editor;
                                    activeStatus = status;
                                    document.getElementById('blog-image-file').click();
                                },
                                'pdf-upload': () => {
                                    activeEditor = editor;
                                    activeStatus = status;
                                    document.getElementById('blog-pdf-file').click();
                                },
                                'image-left': () => alignImage(editor, status, 'blog-image-float-left'),
                                'image-center': () => alignImage(editor, status, 'blog-image-center'),
                                'image-right': () => alignImage(editor, status, 'blog-image-float-right'),
                            },
                        },
                    },
                });

                if (contentField.value) {
                    editor.clipboard.dangerouslyPasteHTML(contentField.value);
                }

                return { editor, contentField };
            }

            function alignImage(editor, status, className) {
                const range = editor.getSelection(true);
                const [image] = range ? editor.getLeaf(range.index) : [];

                if (!image || image.domNode?.tagName !== 'IMG') {
                    status.textContent = 'Place the cursor on an image before choosing its alignment.';
                    return;
                }

                image.domNode.classList.remove('blog-image-float-left', 'blog-image-center', 'blog-image-float-right');
                image.domNode.classList.add(className);
                status.textContent = '';
            }

            async function uploadFile(file, endpoint) {
                const formData = new FormData();
                formData.append('file', file);

                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
                    body: formData,
                });
                const result = await response.json();

                if (!response.ok || typeof result.url !== 'string') {
                    throw new Error(result.message || 'The file could not be uploaded.');
                }

                return result.url;
            }

            const english = createEditor(
                '#blog-editor',
                '#blog-toolbar',
                'blog-content',
                'editor-status',
                'Write your article here…'
            );
            const bengali = createEditor(
                '#blog-editor-bn',
                '#blog-toolbar-bn',
                'blog-content-bn',
                'editor-status-bn',
                'বাংলায় আপনার লেখা এখানে লিখুন…'
            );

            document.getElementById('blog-image-file').addEventListener('change', async (event) => {
                const file = event.target.files[0];
                event.target.value = '';

                if (!file || !activeEditor || !activeStatus) return;

                try {
                    activeStatus.textContent = 'Uploading image…';
                    const url = await uploadFile(file, @json(route('admin.blog-assets.image')));
                    const range = activeEditor.getSelection(true) ?? { index: activeEditor.getLength() - 1 };
                    activeEditor.insertEmbed(range.index, 'image', url, 'user');
                    activeEditor.setSelection(range.index + 1, 0, 'silent');
                    activeStatus.textContent = '';
                } catch (error) {
                    activeStatus.textContent = error.message;
                }
            });

            document.getElementById('blog-pdf-file').addEventListener('change', async (event) => {
                const file = event.target.files[0];
                event.target.value = '';

                if (!file || !activeEditor || !activeStatus) return;

                try {
                    activeStatus.textContent = 'Uploading PDF…';
                    const url = await uploadFile(file, @json(route('admin.blog-assets.pdf')));
                    const range = activeEditor.getSelection(true) ?? { index: activeEditor.getLength() - 1 };
                    activeEditor.insertText(range.index, file.name, { link: url }, 'user');
                    activeEditor.setSelection(range.index + file.name.length, 0, 'silent');
                    activeStatus.textContent = '';
                } catch (error) {
                    activeStatus.textContent = error.message;
                }
            });

            document.getElementById('blog-form').addEventListener('submit', () => {
                english.contentField.value = english.editor.root.innerHTML;
                bengali.contentField.value = bengali.editor.root.innerHTML;
            });
        });
    </script>
@endsection

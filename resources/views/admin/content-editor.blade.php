<section class="admin-card visual-editor" data-visual-editor
    data-save-url="{{route('admin.content-editor.save')}}"
    data-upload-url="{{route('admin.content-editor.upload')}}">
    @if(auth()->user()->isAdmin())
        <div class="visual-editor-toolbar">
            <h2>Website preview</h2>
            <p>Edit text and photos on public pages here. Links, navigation and buttons stay unchanged.</p>
        </div>
        <div class="visual-editor-status" data-content-status role="status" aria-live="polite">Loading website preview…</div>
    @else
        <div class="visual-editor-toolbar">
            <h2>Website preview</h2>
            <p>Edit text and photos on public pages here. Links, navigation and buttons stay unchanged.</p>
        </div>
    @endif
    <div class="visual-editor-frame-wrap">
        <iframe class="visual-editor-frame" data-content-preview data-home-url="{{route('home')}}?visual_preview=1" src="{{route('home')}}?visual_preview=1" title="Live website preview"></iframe>
    </div>
    @if(auth()->user()->isAdmin())
        <div class="visual-editor-footer">
            <div class="visual-editor-actions">
                <button class="btn visual-editor-save" type="button" data-content-save disabled>Hifadhi mabadiliko</button>
                <button class="btn visual-editor-restore" type="button" data-content-restore>Rejesha yaliyohifadhiwa</button>
            </div>
        </div>
    @endif
</section>
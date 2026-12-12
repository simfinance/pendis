<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
    /* ==========================================================
       Modal Ubah Password — selaras dengan halaman Users
       Semua style di-scope ke .cp-modal supaya aman dipakai di semua halaman
       ========================================================== */
    .cp-modal {
        --cp-ink: #06241c;
        --cp-text: #12372d;
        --cp-mute: #5a7a6e;
        --cp-line: rgba(0, 107, 60, .14);
        --cp-line-strong: rgba(0, 107, 60, .32);
        --cp-field: #f5faf8;
        --cp-emerald: #059669;
        --cp-emerald-deep: #047857;
        --cp-teal: #0e7490;
        --cp-danger: #e11d48;
        --cp-radius: 14px;
        font-family: 'Space Grotesk', system-ui, sans-serif;
    }

    .cp-modal .modal-content {
        position: relative;
        background: #fff;
        color: var(--cp-text);
        border: 1px solid var(--cp-line-strong);
        border-radius: var(--cp-radius);
        box-shadow: 0 30px 80px -24px rgba(6, 36, 28, .6);
        overflow: hidden;
    }
    .cp-modal .modal-content::before {
        content: ''; display: block; height: 3px;
        background: linear-gradient(90deg, var(--cp-emerald), #22d3ee, transparent);
    }
    .cp-modal .modal-header { border-bottom: 1px solid var(--cp-line); padding: 16px 22px; }
    .cp-modal .modal-title {
        display: flex; align-items: center; gap: 10px;
        font-size: 1.05rem; font-weight: 600; letter-spacing: -.01em; color: var(--cp-ink);
    }
    .cp-modal .modal-title i { color: var(--cp-emerald); }
    .cp-modal .modal-body { padding: 22px; }
    .cp-modal .modal-footer { border-top: 1px solid var(--cp-line); padding: 14px 22px; }
    .cp-modal .close { color: var(--cp-mute); text-shadow: none; opacity: 1; }
    .cp-modal .close:hover { color: var(--cp-ink); }

    /* Loader */
    .cp-modal .overlay {
        display: none; position: absolute; top: 0; right: 0; bottom: 0; left: 0;
        z-index: 6; background: rgba(255, 255, 255, .75);
    }
    .cp-modal .overlay i {
        position: absolute; top: 50%; left: 50%; margin: -16px 0 0 -16px;
        width: 32px; height: 32px; line-height: 32px; text-align: center;
        color: var(--cp-emerald) !important;
    }

    /* Form */
    .cp-modal .form-group { margin-bottom: 16px; }
    .cp-modal .form-group.mb-0 { margin-bottom: 0; }
    .cp-modal label {
        display: block; margin-bottom: 6px;
        font-size: .84rem; font-weight: 500; color: var(--cp-mute);
    }
    .cp-modal .form-control {
        height: 42px;
        background: var(--cp-field);
        color: var(--cp-ink);
        border: 1px solid var(--cp-line-strong);
        border-radius: 10px;
        font-family: inherit;
        transition: border-color .18s, box-shadow .18s, background .18s;
    }
    .cp-modal .form-control:focus {
        background: #fff; color: var(--cp-ink);
        border-color: var(--cp-emerald);
        box-shadow: 0 0 0 3px rgba(5, 150, 105, .16), 0 0 18px rgba(5, 150, 105, .14);
    }
    .cp-modal .form-control:disabled {
        background: #e8f3ee; color: #1d4a3c; opacity: 1;
        font-family: 'JetBrains Mono', ui-monospace, monospace; font-size: .85rem;
        border-style: dashed;
    }
    .cp-modal .input-group .form-control { border-top-right-radius: 0; border-bottom-right-radius: 0; }
    .cp-modal .cp-toggle {
        color: var(--cp-mute); background: var(--cp-field);
        border: 1px solid var(--cp-line-strong);
        border-top-right-radius: 10px; border-bottom-right-radius: 10px;
        min-width: 46px;
    }
    .cp-modal .cp-toggle:hover { color: var(--cp-emerald-deep); background: #fff; border-color: var(--cp-emerald); }

    /* Status kecocokan password */
    .cp-modal .cp-hint {
        display: none; align-items: center; gap: 6px;
        margin-top: 8px; font-size: .8rem; font-weight: 500;
    }
    .cp-modal #alert-password { color: var(--cp-danger); }
    .cp-modal #ok-password { color: var(--cp-emerald-deep); }

    /* Buttons */
    .cp-modal .btn { border-radius: 10px; font-weight: 600; font-family: inherit; transition: transform .15s, box-shadow .2s, background .2s, opacity .2s; }
    .cp-modal .btn:focus-visible { outline: 2px solid var(--cp-teal); outline-offset: 2px; }
    .cp-modal .btn-success {
        color: #fff; border: 0;
        background: linear-gradient(135deg, var(--cp-emerald-deep), var(--cp-teal));
        box-shadow: 0 10px 22px -10px rgba(4, 120, 87, .75);
    }
    .cp-modal .btn-success:hover:not(:disabled) {
        color: #fff; transform: translateY(-1px);
        box-shadow: 0 14px 28px -10px rgba(4, 120, 87, .9);
    }
    .cp-modal .btn-success:disabled { opacity: .45; box-shadow: none; cursor: not-allowed; }
    .cp-modal .btn-secondary { background: #fff; color: var(--cp-mute); border: 1px solid var(--cp-line-strong); }
    .cp-modal .btn-secondary:hover { color: var(--cp-ink); background: var(--cp-field); }

    @media (prefers-reduced-motion: reduce) {
        .cp-modal * { transition: none !important; }
    }
</style>

<div class="modal fade cp-modal" id="modal-change-password" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="overlay" id="loader-change-password" style="display: none">
                <i class="fas fa-2x fa-spinner fa-spin"></i>
            </div>
            <div class="modal-header">
                <h4 class="modal-title"><i class="fas fa-key"></i> Ubah Password</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" class="form-control" disabled>
                </div>

                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <div class="input-group">
                        <input type="password" id="password" class="form-control" autocomplete="new-password" oninput="checkPassword()">
                        <div class="input-group-append">
                            <button
                                type="button"
                                class="btn cp-toggle"
                                onclick="toggleChangePasswordVisibility('password', this)"
                                aria-label="Tampilkan password"
                                title="Tampilkan password"
                            >
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label for="password_konfirmasi">Konfirmasi Password Baru</label>
                    <div class="input-group">
                        <input type="password" id="password_konfirmasi" class="form-control" autocomplete="new-password" oninput="checkPassword()">
                        <div class="input-group-append">
                            <button
                                type="button"
                                class="btn cp-toggle"
                                onclick="toggleChangePasswordVisibility('password_konfirmasi', this)"
                                aria-label="Tampilkan password"
                                title="Tampilkan password"
                            >
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <span id="alert-password" class="cp-hint" style="display:none">
                        <i class="fas fa-exclamation-circle"></i> Password tidak cocok
                    </span>
                    <span id="ok-password" class="cp-hint" style="display:none">
                        <i class="fas fa-check-circle"></i> Password cocok
                    </span>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times-circle mr-1"></i> Batal</button>
                <button type="button" id="btn-update-password" class="btn btn-success" onclick="updatePassword()"><i class="fas fa-check-circle mr-1"></i> Ubah Password</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<script>
    function toggleChangePasswordVisibility(inputId, button)
    {
        var input    = document.getElementById(inputId)
        var icon     = button.querySelector('i')
        var isHidden = input.type === 'password'
        var label    = isHidden ? 'Sembunyikan password' : 'Tampilkan password'

        input.type = isHidden ? 'text' : 'password'

        icon.classList.toggle('fa-eye', !isHidden)
        icon.classList.toggle('fa-eye-slash', isHidden)

        button.setAttribute('aria-label', label)
        button.setAttribute('title', label)
    }

    function hideChangePasswordFields()
    {
        document.getElementById('password').type = 'password'
        document.getElementById('password_konfirmasi').type = 'password'

        document.querySelectorAll('#modal-change-password .cp-toggle').forEach(function(button) {
            var icon = button.querySelector('i')

            icon.classList.add('fa-eye')
            icon.classList.remove('fa-eye-slash')

            button.setAttribute('aria-label', 'Tampilkan password')
            button.setAttribute('title', 'Tampilkan password')
        })
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (!window.jQuery) return

        // Password selalu kembali tersembunyi saat modal ditutup (tombol Batal, X, Esc, atau klik di luar)
        $('#modal-change-password').on('hidden.bs.modal', hideChangePasswordFields)

        $('#modal-change-password').on('shown.bs.modal', function() {
            $('#password').trigger('focus')
        })
    })

    function changePassword(username)
    {
        $('#username').val(username)
        $('#loader-change-password').show()
        $('#password').val("")
        $('#password_konfirmasi').val("")
        $('#alert-password').hide()
        $('#ok-password').hide()

        hideChangePasswordFields()

        $('#modal-change-password').modal('show');
        $('#loader-change-password').hide()
        $('#btn-update-password').prop('disabled', true);
    }

    function updatePassword()
    {
        $('#loader-change-password').show()
        var username        = $('#username').val()
        var password        = $('#password_konfirmasi').val()

        $.post('<?php echo e(route('users.change-password')); ?>', {username, password, _token: '<?php echo e(csrf_token()); ?>'}, function(e){

            $('#loader-change-password').hide()

            if(e.status == "success")
            {
                Toast.fire({
                    icon: 'success',
                    title: e.message
                })

                $('#modal-change-password').modal('hide');
            }
            else
            {
                Toast.fire({
                    icon: 'error',
                    title: e.message
                })
            }

        }).fail(function(xhr) {
            $('#loader-change-password').hide()

            Toast.fire({
                icon: 'error',
                title: (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal mengubah password.'
            })
        });
    }

    function checkPassword()
    {
        var password            = $('#password').val()
        var password_konfirmasi = $('#password_konfirmasi').val()
        var cocok               = password.length > 0 && password === password_konfirmasi

        $('#btn-update-password').prop('disabled', !cocok)

        $('#alert-password').toggle(password_konfirmasi.length > 0 && password !== password_konfirmasi)
        $('#ok-password').toggle(cocok)
    }
</script><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/components/change-password.blade.php ENDPATH**/ ?>
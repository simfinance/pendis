<div class="modal fade" id="modal-form-pengajuan">

    <div class="modal-dialog modal-dialog-centered modal-xl">

        <div class="modal-content">

            <div class="overlay" id="form-pengajuan" style="display: none">
                <i class="text-navy fas fa-2x fa-spinner fa-spin"></i> &nbsp;
            </div>


            <div class="modal-header">

                <h4 class="modal-title">
                    Pengajuan
                </h4>

                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>


            <div class="modal-body">

                <form id="formPengajuan"
                      enctype="multipart/form-data">

                    <div class="modal-body">

                        <div class="row">


                            {{-- ========================================= --}}
                            {{-- JENIS LAYANAN --}}
                            {{-- ========================================= --}}

                            <div class="col-md-4">

                                <div class="form-group">

                                    <label for="jenis_layanan">

                                        Jenis Layanan

                                        <span class="text-danger">*</span>

                                    </label>


                                    <select
                                        name="jenis_layanan"
                                        id="jenis_layanan"
                                        class="form-control"
                                        required>

                                        <option value="" selected disabled>
                                            -- Pilih Jenis Layanan --
                                        </option>


                                        @foreach($jenis_layanan as $layanan)

                                            <option value="{{ $layanan->id }}">
                                                {{ $layanan->nama_layanan }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>


                            {{-- ========================================= --}}
                            {{-- JENIS DOKUMEN --}}
                            {{-- ========================================= --}}

                            <div class="col-md-4">

                                <div class="form-group">

                                    <label for="service_type_id">

                                        Jenis Dokumen

                                        <span class="text-danger">*</span>

                                    </label>


                                    <select
                                        name="service_type_id"
                                        id="service_type_id"
                                        class="form-control"
                                        required>

                                        <option value="" selected disabled>
                                            -- Pilih Jenis Dokumen --
                                        </option>


                                        @foreach($jenis_dokumen as $dokumen)

                                            <option value="{{ $dokumen->id }}">
                                                {{ $dokumen->nama_dokumen }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>


                            {{-- ========================================= --}}
                            {{-- TIPE PENGAJUAN --}}
                            {{-- ========================================= --}}

                            <div class="col-md-4">

                                <div class="form-group">

                                    <label for="submission_type">

                                        Tipe Pengajuan

                                        <span class="text-danger">*</span>

                                    </label>


                                    <select
                                        name="submission_type"
                                        id="submission_type"
                                        class="form-control"
                                        required>

                                        <option value="none" disabled selected>
                                            -- Pilih Tipe Pengajuan --
                                        </option>


                                        @foreach($jenis_pengajuan as $pengajuan)

                                            <option value="{{ $pengajuan->id }}">
                                                {{ $pengajuan->nama_pengajuan }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>


                            {{-- ========================================= --}}
                            {{-- JUDUL --}}
                            {{-- ========================================= --}}

                            <div class="col-md-12">

                                <div class="form-group">

                                    <label for="title">

                                        Judul

                                        <span class="text-danger">*</span>

                                    </label>


                                    <input
                                        type="text"
                                        name="title"
                                        id="title"
                                        class="form-control"
                                        placeholder="Contoh: MoU Pendidikan dengan XYZ"
                                        required>

                                </div>

                            </div>


                            {{-- ========================================= --}}
                            {{-- Nama Pemohon/Pengusul --}}
                            {{-- ========================================= --}}

                            <div class="col-md-4">

                                <div class="form-group">

                                    <label for="partner_name">
                                        Nama Pemohon/Pengusul
                                    </label>


                                    <input
                                        type="text"
                                        name="partner_name"
                                        id="partner_name"
                                        class="form-control"
                                        placeholder="Nama pemohon/pengusul">

                                </div>

                            </div>

                            <div class="col-md-4">

                                <div class="form-group">

                                    <label for="partner_email">
                                        Email Pemohon/Pengusul
                                    </label>


                                    <input
                                        type="email"
                                        name="partner_email"
                                        id="partner_email"
                                        class="form-control"
                                        placeholder="Email pemohon/pengusul">

                                </div>

                            </div>


                            {{-- ========================================= --}}
                            {{-- UNIT PEMOHON --}}
                            {{-- ========================================= --}}

                            <div class="col-md-4">

                                <div class="form-group">

                                    <label for="applicant_unit_id">

                                        Unit Pemohon

                                        <span class="text-danger">*</span>

                                    </label>


                                    <select
                                        name="applicant_unit_id"
                                        id="applicant_unit_id"
                                        class="form-control"
                                        required>

                                        <option value="none" disabled selected>
                                            -- Pilih Unit Pemohon --
                                        </option>


                                        @foreach($unit as $div)

                                            <option value="{{ $div->id }}">
                                                {{ $div->nama_unit_kerja }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>


                            <div class="col-md-4">

                                <div class="form-group">

                                    <label for="id_divisi_tujuan">
                                        Divisi Tujuan
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        name="id_divisi_tujuan"
                                        id="id_divisi_tujuan"
                                        class="form-control"
                                        required>

                                        <option value="">-- Pilih Divisi Tujuan --</option>

                                        @foreach($divisions as $division)
                                            <option
                                                value="{{ $division->id }}"
                                                {{ (int) optional(Auth::user())->id_divisi === (int) $division->id ? 'selected' : '' }}>
                                                {{ $division->nama_divisi }}
                                            </option>
                                        @endforeach

                                    </select>

                                </div>

                            </div>


                            {{-- ========================================= --}}
                            {{-- Keterangan/Deskripsi --}}
                            {{-- ========================================= --}}

                            <div class="col-md-12">

                                <div class="form-group">

                                    <label for="scope">
                                        Keterangan/Deskripsi
                                    </label>


                                    <textarea
                                        name="scope"
                                        id="scope"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Jelaskan Keterangan/Deskripsi"></textarea>

                                </div>

                            </div>


                            {{-- ========================================= --}}
                            {{-- DOKUMEN AWAL --}}
                            {{-- ========================================= --}}

                            <div class="col-md-12">

                                <div class="form-group">

                                    <label for="document">
                                        Dokumen Awal
                                    </label>


                                    <div class="custom-file">

                                        <input
                                            type="file"
                                            name="document"
                                            id="document"
                                            class="custom-file-input"
                                            accept=".pdf,.doc,.docx">


                                        <label
                                            class="custom-file-label"
                                            for="document">

                                            Pilih dokumen

                                        </label>

                                    </div>


                                    <small class="form-text text-muted">

                                        Format yang diperbolehkan: PDF, DOC, DOCX.

                                    </small>

                                </div>

                            </div>


                        </div>

                    </div>

                </form>

            </div>


            <div class="modal-footer justify-content-between">

                <button type="button"
                        class="btn btn-danger"
                        onclick="submitPengajuan(0)">

                    <i class="fas fa-save"></i> &nbsp;

                    Simpan Sebagai Draft

                </button>


                <button type="button"
                        class="btn btn-success"
                        onclick="submitPengajuan(1)">

                    <i class="fas fa-paper-plane"></i> &nbsp;

                    Kirim Pengajuan

                </button>

            </div>

        </div>

    </div>

</div>



<script>

    // =========================================================
    // OPEN MODAL FORM PENGAJUAN
    // =========================================================

    function openModalFormPengajuan()
    {
        $('#modal-form-pengajuan').modal('show');
    }



    // =========================================================
    // SUBMIT PENGAJUAN
    // =========================================================

    function submitPengajuan(status)
    {
        let form = $('#formPengajuan')[0];


        // Validasi HTML5 tetap berjalan
        if (!form.checkValidity())
        {
            form.reportValidity();
            return;
        }


        // FormData akan mengambil seluruh input termasuk file
        let formData = new FormData(form);


        // Tambahkan status berdasarkan tombol
        formData.append('status', status);


        // Tampilkan loading overlay
        $('#form-pengajuan').show();


        $.ajax({

            url: "{{ route('workflow.submit-pengajuan') }}",

            type: "POST",

            data: formData,

            // Wajib false untuk upload file
            processData: false,

            contentType: false,

            headers: {

                'X-CSRF-TOKEN': "{{ csrf_token() }}"

            },


            success: function(response)
            {
                $('#form-pengajuan').hide();


                if (response.status === 'success')
                {

                    $('#modal-form-pengajuan').modal('hide');


                    // Reset form
                    $('#formPengajuan')[0].reset();
                    $('#id_divisi_tujuan').val('{{ Auth::user()->id_divisi }}').trigger('change');


                    // Reset Jenis Layanan
                    $('#jenis_layanan')
                        .val(null)
                        .trigger('change');


                    // Reset Jenis Dokumen
                    $('#service_type_id')
                        .empty()
                        .append(
                            '<option value="">-- Pilih Jenis Layanan Terlebih Dahulu --</option>'
                        )
                        .val(null)
                        .trigger('change');


                    // Reset label file AdminLTE
                    $('#document')
                        .next('.custom-file-label')
                        .html('Pilih dokumen');


                    Toast.fire({

                        icon: response.status,

                        title: response.message

                    });


                    loadDataPengajuan();

                }
                else
                {

                    Toast.fire({

                        icon: 'error',

                        title: 'Pengajuan gagal diproses'

                    });

                }

            },


            error: function(xhr)
            {

                $('#form-pengajuan').hide();


                let message =
                    'Terjadi kesalahan saat mengirim pengajuan.';


                if (xhr.responseJSON)
                {

                    if (xhr.responseJSON.message)
                    {
                        message = xhr.responseJSON.message;
                    }


                    // Jika Laravel mengembalikan validation errors
                    if (xhr.responseJSON.errors)
                    {

                        let errors = xhr.responseJSON.errors;


                        message = '';


                        $.each(errors, function(key, value)
                        {

                            message += value[0] + '<br>';

                        });

                    }

                }


                Toast.fire({

                    icon: 'info',

                    title: message

                });

            }

        });

    }



    // =========================================================
    // MENAMPILKAN NAMA FILE PADA CUSTOM-FILE ADMINLTE
    // =========================================================

    $(document).on('change', '#document', function()
    {

        let fileName = $(this).val().split('\\').pop();


        $(this)
            .next('.custom-file-label')
            .html(fileName || 'Pilih dokumen');

    });



    // =========================================================
    // LOAD DATA JENIS DOKUMEN
    // BERDASARKAN JENIS LAYANAN
    // =========================================================

    function loadDataDokumen()
    {

        // Ambil ID Jenis Layanan
        var id_master_layanan = $('#jenis_layanan').val();


        // Reset isi Jenis Dokumen
        $('#service_type_id')
            .empty()
            .append(
                '<option value="">-- Memuat Jenis Dokumen... --</option>'
            )
            .prop('disabled', true);


        // Refresh Select2
        $('#service_type_id')
            .val(null)
            .trigger('change');


        // Jika Jenis Layanan belum dipilih
        if (!id_master_layanan)
        {

            $('#service_type_id')
                .empty()
                .append(
                    '<option value="">-- Pilih Jenis Layanan Terlebih Dahulu --</option>'
                )
                .prop('disabled', false)
                .val(null)
                .trigger('change');


            return;

        }


        // =====================================================
        // AJAX AMBIL JENIS DOKUMEN
        // =====================================================

        $.ajax({

            url: "{{ route('system.jenis-dokumen') }}",

            type: "POST",

            data: {

                id_master_layanan: id_master_layanan,

                _token: "{{ csrf_token() }}"

            },


            success: function(response)
            {

                // Reset option
                $('#service_type_id')
                    .empty()
                    .append(
                        '<option value="">-- Pilih Jenis Dokumen --</option>'
                    );


                // =================================================
                // AMBIL DATA RESPONSE
                // =================================================

                let data = response.data ?? response;


                if (Array.isArray(data) && data.length > 0)
                {

                    $.each(data, function(index, dokumen)
                    {

                        $('#service_type_id').append(

                            $('<option>', {

                                value: dokumen.id,

                                text: dokumen.nama_dokumen

                            })

                        );

                    });

                }
                else
                {

                    $('#service_type_id')
                        .append(
                            '<option value="">-- Jenis Dokumen Tidak Tersedia --</option>'
                        );

                }


                // Aktifkan kembali
                $('#service_type_id')
                    .prop('disabled', false);


                // Refresh Select2
                $('#service_type_id')
                    .val(null)
                    .trigger('change');

            },


            error: function(xhr)
            {

                $('#service_type_id')
                    .empty()
                    .append(
                        '<option value="">-- Gagal Memuat Jenis Dokumen --</option>'
                    )
                    .prop('disabled', false)
                    .val(null)
                    .trigger('change');


                let message =
                    'Gagal mengambil data Jenis Dokumen.';


                if (xhr.responseJSON)
                {

                    if (xhr.responseJSON.message)
                    {
                        message = xhr.responseJSON.message;
                    }

                }


                Toast.fire({

                    icon: 'error',

                    title: message

                });

            }

        });

    }



    // =========================================================
    // INIT SELECT2
    // =========================================================

    $(document).ready(function()
    {

        // =====================================================
        // SELECT2 JENIS LAYANAN
        // =====================================================

        $('#jenis_layanan').select2({

            theme: 'bootstrap4',

            width: '100%',

            placeholder: '-- Pilih Jenis Layanan --',

            allowClear: true,

            dropdownParent: $('#modal-form-pengajuan')

        });


        // =====================================================
        // SELECT2 JENIS DOKUMEN
        // =====================================================

        $('#service_type_id').select2({

            theme: 'bootstrap4',

            width: '100%',

            placeholder: '-- Pilih Jenis Dokumen --',

            allowClear: true,

            dropdownParent: $('#modal-form-pengajuan')

        });


        // =====================================================
        // SELECT2 TIPE PENGAJUAN
        // =====================================================

        $('#submission_type').select2({

            theme: 'bootstrap4',

            width: '100%',

            dropdownParent: $('#modal-form-pengajuan')

        });


        // =====================================================
        // SELECT2 UNIT PEMOHON
        // =====================================================

        $('#id_divisi_tujuan').select2({

            theme: 'bootstrap4',

            width: '100%',

            dropdownParent: $('#modal-form-pengajuan')

        });

        $('#applicant_unit_id').select2({

            theme: 'bootstrap4',

            width: '100%',

            dropdownParent: $('#modal-form-pengajuan')

        });

    });

</script>
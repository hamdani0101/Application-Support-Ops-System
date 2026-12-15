@extends('layouts.frontend')

@section('title', 'APSOS - Sistem Ticketing & Dukungan Operasional')
@section('body_class', 'page-home')

@section('content')
    <section class="hero hero-split">
        <div class="hero-copy">
            <p class="eyebrow">
                <span class="eyebrow-dot"></span>
                Platform ticketing untuk tim operasional
            </p>
            <h1 class="hero-title">
                Laporkan masalah.
                <span class="text-brand">Kami tangani sampai tuntas.</span>
            </h1>
            <p class="hero-lead">
                APSOS membantu pengguna melaporkan kendala dan tim ops memantau, menetapkan prioritas,
                serta menyelesaikannya dalam satu alur yang jelas dan transparan.
            </p>

            <div class="hero-actions">
                @auth
                    <a href="{{ route('tickets.create') }}" class="btn-brand waves-effect waves-light">
                        <span>Lapor Masalah</span>
                        <span class="material-icons-round btn-icon">arrow_forward</span>
                    </a>
                    <a href="{{ route('tickets.index') }}" class="btn-ghost-brand">
                        Lihat Semua Tiket
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-brand waves-effect waves-light">
                        <span>Mulai Sekarang</span>
                        <span class="material-icons-round btn-icon">arrow_forward</span>
                    </a>
                    <a href="{{ route('login') }}" class="btn-ghost-brand">
                        Masuk ke Akun
                    </a>
                @endauth
            </div>

            <div class="hero-trust">
                <div class="trust-avatars" aria-hidden="true">
                    <span class="avatar">A</span>
                    <span class="avatar">P</span>
                    <span class="avatar">S</span>
                </div>
                <p class="trust-text">Dipercaya tim untuk menangani laporan harian dengan lebih rapi.</p>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-visual-card">
                <div class="visual-chrome">
                    <span class="dot red"></span>
                    <span class="dot yellow"></span>
                    <span class="dot green"></span>
                    <span class="chrome-title">Dashboard APSOS</span>
                </div>
                <div class="visual-body">
                    <div class="visual-topbar">
                        <div>
                            <p class="visual-app-name">Ringkasan Tiket</p>
                            <p class="visual-app-sub">Update real-time</p>
                        </div>
                        <span class="visual-badge-live"><span class="pulse"></span>Live</span>
                    </div>

                    <div class="visual-stats">
                        <div class="vstat">
                            <p class="vstat-label">Open</p>
                            <p class="vstat-value">12</p>
                            <p class="vstat-note">Perlu ditindak</p>
                        </div>
                        <div class="vstat">
                            <p class="vstat-label">In Progress</p>
                            <p class="vstat-value">7</p>
                            <p class="vstat-note">Sedang dikerjakan</p>
                        </div>
                        <div class="vstat">
                            <p class="vstat-label">Resolved</p>
                            <p class="vstat-value">48</p>
                            <p class="vstat-note">Selesai bulan ini</p>
                        </div>
                    </div>

                    <div class="visual-table">
                        <div class="vrow vrow-head">
                            <span>Tiket</span>
                            <span>Prioritas</span>
                            <span>Status</span>
                        </div>
                        <div class="vrow">
                            <span class="vrow-title"><span class="vrow-id">#128</span> Printer lantai 2 macet</span>
                            <span><span class="pill pill-high">High</span></span>
                            <span><span class="pill pill-progress">In Progress</span></span>
                        </div>
                        <div class="vrow">
                            <span class="vrow-title"><span class="vrow-id">#127</span> Akses VPN gagal</span>
                            <span><span class="pill pill-medium">Medium</span></span>
                            <span><span class="pill pill-open">Open</span></span>
                        </div>
                        <div class="vrow">
                            <span class="vrow-title"><span class="vrow-id">#126</span> Update email signature</span>
                            <span><span class="pill pill-low">Low</span></span>
                            <span><span class="pill pill-resolved">Resolved</span></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-glow hero-glow-a" aria-hidden="true"></div>
            <div class="hero-glow hero-glow-b" aria-hidden="true"></div>
        </div>
    </section>

    <section class="stats-strip" aria-label="Sorotan">
        <div class="stat-item">
            <p class="stat-num">1</p>
            <p class="stat-label">Portal terpadu</p>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <p class="stat-num">3</p>
            <p class="stat-label">Peran pengguna</p>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <p class="stat-num">100%</p>
            <p class="stat-label">Terpantau</p>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <p class="stat-num">&lt; 1m</p>
            <p class="stat-label">Buat tiket baru</p>
        </div>
    </section>

    <section class="section-block" id="fitur">
        <div class="section-head section-head-center">
            <p class="eyebrow eyebrow-center"><span class="eyebrow-dot"></span>Fitur utama</p>
            <h2 class="section-title">Semua yang tim Anda butuhkan untuk <span class="text-brand">menangani masalah</span></h2>
            <p class="section-lead">Dari pelaporan sampai penyelesaian, setiap langkah tercatat rapi dalam satu tempat.</p>
        </div>

        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <span class="material-icons-round">edit_note</span>
                </div>
                <h3 class="feature-title">Pelaporan mudah</h3>
                <p class="feature-desc">Pengguna cukup isi judul, deskripsi, dan prioritas. Tiket langsung masuk ke antrian ops.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <span class="material-icons-round">assignment_ind</span>
                </div>
                <h3 class="feature-title">Penugasan jelas</h3>
                <p class="feature-desc">Tim ops dapat menetapkan penanggung jawab agar setiap masalah punya pemilik yang jelas.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <span class="material-icons-round">track_changes</span>
                </div>
                <h3 class="feature-title">Status transparan</h3>
                <p class="feature-desc">Pantau progres dari <em>Open</em>, <em>In Progress</em>, hingga <em>Resolved</em> tanpa perlu menebak-nebak.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <span class="material-icons-round">monitor_heart</span>
                </div>
                <h3 class="feature-title">Monitoring sistem</h3>
                <p class="feature-desc">Panel status dan log viewer membantu tim ops memantau kesehatan aplikasi secara real-time.</p>
            </div>
        </div>
    </section>

    <section class="section-block section-split" id="cara-kerja">
        <div class="split-visual">
            <div class="workflow-card">
                <div class="workflow-card-head">
                    <span class="workflow-card-title">Alur penanganan tiket</span>
                    <span class="pill pill-open">Sederhana</span>
                </div>
                <ol class="workflow-steps">
                    <li class="workflow-step">
                        <span class="step-num">1</span>
                        <div class="step-body">
                            <p class="step-title">Pengguna melapor</p>
                            <p class="step-desc">Kirim detail masalah dan tingkat prioritasnya.</p>
                        </div>
                        <span class="step-check material-icons-round">check_circle</span>
                    </li>
                    <li class="workflow-step">
                        <span class="step-num">2</span>
                        <div class="step-body">
                            <p class="step-title">Ops menindaklanjuti</p>
                            <p class="step-desc">Tiket ditinjau, ditugaskan, dan status diperbarui.</p>
                        </div>
                        <span class="step-check material-icons-round">check_circle</span>
                    </li>
                    <li class="workflow-step">
                        <span class="step-num">3</span>
                        <div class="step-body">
                            <p class="step-title">Masalah terselesaikan</p>
                            <p class="step-desc">Pelapor bisa melihat hasil akhir dengan jelas.</p>
                        </div>
                        <span class="step-check material-icons-round">check_circle</span>
                    </li>
                </ol>
            </div>
        </div>
        <div class="split-copy">
            <p class="eyebrow"><span class="eyebrow-dot"></span>Cara kerja</p>
            <h2 class="section-title">Alur kerja yang rapi, dari laporan hingga selesai.</h2>
            <p class="section-lead">Tidak ada lagi laporan yang tercecer di chat. APSOS memberi jalur yang jelas untuk setiap masalah, sehingga tim bisa fokus menyelesaikan—bukan mencari-cari informasi.</p>
            <ul class="check-list">
                <li><span class="material-icons-round check-icon">check_circle</span><span>Satu tempat untuk semua laporan masuk</span></li>
                <li><span class="material-icons-round check-icon">check_circle</span><span>Prioritas dan penugasan yang eksplisit</span></li>
                <li><span class="material-icons-round check-icon">check_circle</span><span>Riwayat status yang mudah dipantau</span></li>
            </ul>
            <div class="split-cta">
                @auth
                    <a href="{{ route('tickets.create') }}" class="btn-brand waves-effect waves-light">Buat Tiket Sekarang</a>
                @else
                    <a href="{{ route('register') }}" class="btn-brand waves-effect waves-light">Coba Gratis</a>
                @endauth
            </div>
        </div>
    </section>

    <section class="section-block" id="peran">
        <div class="section-head section-head-center">
            <p class="eyebrow eyebrow-center"><span class="eyebrow-dot"></span>Untuk setiap peran</p>
            <h2 class="section-title">Satu sistem, <span class="text-brand">tiga peran</span> yang saling terhubung</h2>
            <p class="section-lead">Hak akses yang tepat untuk setiap orang di tim Anda.</p>
        </div>
        <div class="role-grid">
            <div class="role-card">
                <div class="role-icon-wrap role-icon-user"><span class="material-icons-round">person</span></div>
                <h3 class="role-title">User</h3>
                <p class="role-desc">Melaporkan masalah dan memantau progres tiket miliknya sendiri.</p>
            </div>
            <div class="role-card role-card-featured">
                <div class="role-badge">Paling aktif</div>
                <div class="role-icon-wrap role-icon-ops"><span class="material-icons-round">support_agent</span></div>
                <h3 class="role-title">Ops</h3>
                <p class="role-desc">Meninjau, menugaskan, memperbarui status, serta memantau log dan kesehatan sistem.</p>
            </div>
            <div class="role-card">
                <div class="role-icon-wrap role-icon-admin"><span class="material-icons-round">admin_panel_settings</span></div>
                <h3 class="role-title">Admin</h3>
                <p class="role-desc">Mengelola akun pengguna dan peran agar operasional tetap terkendali.</p>
            </div>
        </div>
    </section>

    <section class="cta-banner">
        <div class="cta-inner">
            <div class="cta-copy">
                <h2 class="cta-title">Siap menangani masalah dengan lebih cepat?</h2>
                <p class="cta-lead">Mulai gunakan APSOS dan buat alur pelaporan tim Anda lebih teratur hari ini.</p>
            </div>
            <div class="cta-action">
                @auth
                    <a href="{{ route('tickets.create') }}" class="btn-brand btn-brand-lg waves-effect waves-light">Lapor Masalah Sekarang</a>
                @else
                    <a href="{{ route('register') }}" class="btn-brand btn-brand-lg waves-effect waves-light">Daftar Gratis</a>
                    <p class="cta-note">Tanpa biaya. Siap dipakai.</p>
                @endauth
            </div>
        </div>
    </section>
@endsection

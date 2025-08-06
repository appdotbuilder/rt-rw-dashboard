import { type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';

export default function Welcome() {
    const { auth } = usePage<SharedData>().props;

    return (
        <>
            <Head title="RT/RW Community Dashboard">
                <link rel="preconnect" href="https://fonts.bunny.net" />
                <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
            </Head>
            <div className="flex min-h-screen flex-col items-center bg-gradient-to-br from-blue-50 to-indigo-100 p-6 text-gray-900 lg:justify-center lg:p-8 dark:from-gray-900 dark:to-gray-800 dark:text-gray-100">
                <header className="mb-6 w-full max-w-[335px] text-sm lg:max-w-6xl">
                    <nav className="flex items-center justify-end gap-4">
                        {auth.user ? (
                            <Link
                                href={route('dashboard')}
                                className="inline-block rounded-lg border border-blue-200 bg-white px-6 py-2.5 text-sm font-medium text-blue-600 shadow-sm transition-all hover:bg-blue-50 hover:shadow-md dark:border-blue-800 dark:bg-gray-800 dark:text-blue-400 dark:hover:bg-gray-700"
                            >
                                🏠 Dashboard
                            </Link>
                        ) : (
                            <>
                                <Link
                                    href={route('login')}
                                    className="inline-block rounded-lg px-6 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400"
                                >
                                    Masuk
                                </Link>
                                <Link
                                    href={route('register')}
                                    className="inline-block rounded-lg border border-blue-200 bg-white px-6 py-2.5 text-sm font-medium text-blue-600 shadow-sm transition-all hover:bg-blue-50 hover:shadow-md dark:border-blue-800 dark:bg-gray-800 dark:text-blue-400 dark:hover:bg-gray-700"
                                >
                                    Daftar
                                </Link>
                            </>
                        )}
                    </nav>
                </header>

                <div className="flex w-full items-center justify-center opacity-100 transition-opacity duration-750 lg:grow">
                    <main className="flex w-full max-w-6xl flex-col items-center text-center">
                        {/* Hero Section */}
                        <div className="mb-12">
                            <div className="mb-6 text-6xl">🏘️</div>
                            <h1 className="mb-4 text-4xl font-bold text-gray-900 lg:text-6xl dark:text-white">
                                Dashboard RT/RW
                            </h1>
                            <p className="mx-auto max-w-2xl text-lg text-gray-600 lg:text-xl dark:text-gray-300">
                                Sistem manajemen komprehensif untuk pengelolaan data warga, keuangan, 
                                surat menyurat, dan pelaporan komunitas RT/RW Anda.
                            </p>
                        </div>

                        {/* Features Grid */}
                        <div className="mb-12 grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                            <div className="rounded-xl bg-white p-6 shadow-lg transition-transform hover:scale-105 dark:bg-gray-800">
                                <div className="mb-4 text-3xl">👥</div>
                                <h3 className="mb-2 text-lg font-semibold text-gray-900 dark:text-white">
                                    Manajemen Warga
                                </h3>
                                <p className="text-sm text-gray-600 dark:text-gray-300">
                                    CRUD data warga lengkap dengan NIK, alamat, status keluarga, dan pencarian canggih
                                </p>
                            </div>

                            <div className="rounded-xl bg-white p-6 shadow-lg transition-transform hover:scale-105 dark:bg-gray-800">
                                <div className="mb-4 text-3xl">💰</div>
                                <h3 className="mb-2 text-lg font-semibold text-gray-900 dark:text-white">
                                    Keuangan Komunitas
                                </h3>
                                <p className="text-sm text-gray-600 dark:text-gray-300">
                                    Pencatatan pemasukan & pengeluaran dengan laporan keuangan dan saldo terkini
                                </p>
                            </div>

                            <div className="rounded-xl bg-white p-6 shadow-lg transition-transform hover:scale-105 dark:bg-gray-800">
                                <div className="mb-4 text-3xl">📋</div>
                                <h3 className="mb-2 text-lg font-semibold text-gray-900 dark:text-white">
                                    Surat Menyurat
                                </h3>
                                <p className="text-sm text-gray-600 dark:text-gray-300">
                                    Template otomatis untuk surat domisili, izin keramaian, dan surat pengantar
                                </p>
                            </div>

                            <div className="rounded-xl bg-white p-6 shadow-lg transition-transform hover:scale-105 dark:bg-gray-800">
                                <div className="mb-4 text-3xl">📊</div>
                                <h3 className="mb-2 text-lg font-semibold text-gray-900 dark:text-white">
                                    Laporan & Analitik
                                </h3>
                                <p className="text-sm text-gray-600 dark:text-gray-300">
                                    Demografis warga, laporan keuangan, dan statistik surat yang diterbitkan
                                </p>
                            </div>
                        </div>

                        {/* Dashboard Preview */}
                        <div className="mb-12 w-full max-w-4xl">
                            <h2 className="mb-6 text-2xl font-bold text-gray-900 dark:text-white">
                                Fitur Dashboard
                            </h2>
                            <div className="rounded-xl bg-white p-8 shadow-xl dark:bg-gray-800">
                                <div className="grid gap-6 md:grid-cols-3">
                                    <div className="text-center">
                                        <div className="mb-2 text-2xl font-bold text-blue-600">👤 Data Warga</div>
                                        <p className="text-sm text-gray-600 dark:text-gray-300">
                                            ✅ Profil lengkap dengan NIK<br />
                                            ✅ Status keluarga & pekerjaan<br />
                                            ✅ Filter & pencarian advanced
                                        </p>
                                    </div>
                                    <div className="text-center">
                                        <div className="mb-2 text-2xl font-bold text-green-600">💳 Keuangan</div>
                                        <p className="text-sm text-gray-600 dark:text-gray-300">
                                            ✅ Kategori pemasukan & pengeluaran<br />
                                            ✅ Laporan bulanan & tahunan<br />
                                            ✅ Monitoring saldo real-time
                                        </p>
                                    </div>
                                    <div className="text-center">
                                        <div className="mb-2 text-2xl font-bold text-purple-600">📨 Administrasi</div>
                                        <p className="text-sm text-gray-600 dark:text-gray-300">
                                            ✅ Surat keterangan domisili<br />
                                            ✅ Izin keramaian otomatis<br />
                                            ✅ Log & tracking surat terbit
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Call to Action */}
                        <div className="text-center">
                            {auth.user ? (
                                <Link
                                    href={route('dashboard')}
                                    className="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-8 py-4 text-lg font-semibold text-white shadow-lg transition-all hover:bg-blue-700 hover:shadow-xl"
                                >
                                    🚀 Buka Dashboard
                                </Link>
                            ) : (
                                <div className="flex flex-col items-center gap-4 sm:flex-row sm:justify-center">
                                    <Link
                                        href={route('login')}
                                        className="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-8 py-4 text-lg font-semibold text-white shadow-lg transition-all hover:bg-blue-700 hover:shadow-xl"
                                    >
                                        🔑 Masuk Sekarang
                                    </Link>
                                    <Link
                                        href={route('register')}
                                        className="inline-flex items-center gap-2 rounded-lg border-2 border-blue-600 px-8 py-4 text-lg font-semibold text-blue-600 transition-all hover:bg-blue-50 dark:hover:bg-blue-900/20"
                                    >
                                        📝 Daftar Gratis
                                    </Link>
                                </div>
                            )}
                            <p className="mt-4 text-sm text-gray-500 dark:text-gray-400">
                                Mulai kelola komunitas RT/RW Anda dengan lebih efisien hari ini!
                            </p>
                        </div>

                        {/* Footer */}
                        <footer className="mt-16 text-sm text-gray-500 dark:text-gray-400">
                            <div className="flex items-center justify-center gap-2">
                                <span>Dibuat dengan</span>
                                <span className="text-red-500">❤️</span>
                                <span>untuk komunitas Indonesia</span>
                            </div>
                        </footer>
                    </main>
                </div>
            </div>
        </>
    );
}
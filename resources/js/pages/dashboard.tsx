import { Head } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';

interface DashboardProps {
    residentStats: {
        total_residents: number;
        active_residents: number;
        head_of_family: number;
        family_members: number;
    };
    genderStats: Array<{
        gender: string;
        count: number;
    }>;
    ageGroups: {
        '0-17': number;
        '18-39': number;
        '40-59': number;
        '60+': number;
    };
    financialStats: {
        total_income: number;
        total_expense: number;
        current_balance: number;
        this_month_income: number;
        this_month_expense: number;
    };
    correspondenceStats: {
        total_letters: number;
        issued_letters: number;
        domicile_letters: number;
        event_permit_letters: number;
        introduction_letters: number;
    };
    recentResidents: Array<{
        id: number;
        full_name: string;
        nik: string;
        status: string;
        created_at: string;
    }>;
    recentTransactions: Array<{
        id: number;
        description: string;
        amount: number;
        type: string;
        transaction_date: string;
    }>;
    recentLetters: Array<{
        id: number;
        letter_type: string;
        letter_number: string;
        resident: {
            full_name: string;
        };
        issue_date: string;
    }>;
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

export default function Dashboard({
    residentStats,
    genderStats,
    ageGroups,
    financialStats,
    correspondenceStats,
    recentResidents,
    recentTransactions,
    recentLetters,
}: DashboardProps) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
        }).format(amount);
    };

    const formatDate = (dateString: string) => {
        return new Date(dateString).toLocaleDateString('id-ID');
    };

    const getLetterTypeLabel = (type: string) => {
        const labels = {
            domicile: 'Domisili',
            event_permit: 'Izin Keramaian',
            introduction: 'Pengantar',
        };
        return labels[type as keyof typeof labels] || type;
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard RT/RW" />
            <div className="flex h-full flex-1 flex-col gap-6 rounded-xl p-6">
                {/* Welcome Section */}
                <div className="rounded-lg bg-gradient-to-r from-blue-500 to-purple-600 p-6 text-white">
                    <h1 className="text-2xl font-bold">🏘️ Dashboard RT/RW</h1>
                    <p className="mt-2 text-blue-100">
                        Selamat datang di sistem manajemen komunitas RT/RW Anda
                    </p>
                </div>

                {/* Statistics Cards */}
                <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    {/* Residents Stats */}
                    <div className="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Total Warga</p>
                                <p className="text-3xl font-bold text-gray-900 dark:text-white">
                                    {residentStats.total_residents}
                                </p>
                            </div>
                            <div className="rounded-full bg-blue-100 p-3 dark:bg-blue-900">
                                <span className="text-2xl">👥</span>
                            </div>
                        </div>
                        <p className="mt-2 text-xs text-gray-500">
                            {residentStats.active_residents} aktif
                        </p>
                    </div>

                    {/* Financial Balance */}
                    <div className="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Saldo Kas</p>
                                <p className="text-2xl font-bold text-green-600">
                                    {formatCurrency(financialStats.current_balance)}
                                </p>
                            </div>
                            <div className="rounded-full bg-green-100 p-3 dark:bg-green-900">
                                <span className="text-2xl">💰</span>
                            </div>
                        </div>
                    </div>

                    {/* Letters Issued */}
                    <div className="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Surat Terbit</p>
                                <p className="text-3xl font-bold text-purple-600">
                                    {correspondenceStats.issued_letters}
                                </p>
                            </div>
                            <div className="rounded-full bg-purple-100 p-3 dark:bg-purple-900">
                                <span className="text-2xl">📋</span>
                            </div>
                        </div>
                        <p className="mt-2 text-xs text-gray-500">
                            dari {correspondenceStats.total_letters} total
                        </p>
                    </div>

                    {/* Head of Families */}
                    <div className="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Kepala Keluarga</p>
                                <p className="text-3xl font-bold text-orange-600">
                                    {residentStats.head_of_family}
                                </p>
                            </div>
                            <div className="rounded-full bg-orange-100 p-3 dark:bg-orange-900">
                                <span className="text-2xl">👨‍👩‍👧‍👦</span>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Charts and Analytics */}
                <div className="grid gap-6 lg:grid-cols-3">
                    {/* Age Demographics */}
                    <div className="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <h3 className="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                            Demografi Usia
                        </h3>
                        <div className="space-y-3">
                            {Object.entries(ageGroups).map(([ageRange, count]) => (
                                <div key={ageRange} className="flex items-center justify-between">
                                    <span className="text-sm text-gray-600 dark:text-gray-400">
                                        {ageRange} tahun
                                    </span>
                                    <span className="font-semibold">{count} orang</span>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Gender Distribution */}
                    <div className="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <h3 className="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                            Distribusi Gender
                        </h3>
                        <div className="space-y-3">
                            {genderStats.map((stat) => (
                                <div key={stat.gender} className="flex items-center justify-between">
                                    <span className="text-sm text-gray-600 dark:text-gray-400">
                                        {stat.gender === 'male' ? '👨 Laki-laki' : '👩 Perempuan'}
                                    </span>
                                    <span className="font-semibold">{stat.count} orang</span>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Financial Summary */}
                    <div className="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <h3 className="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                            Ringkasan Keuangan
                        </h3>
                        <div className="space-y-3">
                            <div className="flex items-center justify-between">
                                <span className="text-sm text-green-600">💹 Total Pemasukan</span>
                                <span className="font-semibold text-green-600">
                                    {formatCurrency(financialStats.total_income)}
                                </span>
                            </div>
                            <div className="flex items-center justify-between">
                                <span className="text-sm text-red-600">📉 Total Pengeluaran</span>
                                <span className="font-semibold text-red-600">
                                    {formatCurrency(financialStats.total_expense)}
                                </span>
                            </div>
                            <div className="flex items-center justify-between border-t pt-2">
                                <span className="text-sm font-semibold">Bulan Ini:</span>
                                <span className="font-semibold text-blue-600">
                                    {formatCurrency(financialStats.this_month_income - financialStats.this_month_expense)}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Recent Activities */}
                <div className="grid gap-6 lg:grid-cols-3">
                    {/* Recent Residents */}
                    <div className="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <h3 className="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                            Warga Terbaru
                        </h3>
                        <div className="space-y-3">
                            {recentResidents.slice(0, 5).map((resident) => (
                                <div key={resident.id} className="flex items-center justify-between">
                                    <div>
                                        <p className="text-sm font-medium">{resident.full_name}</p>
                                        <p className="text-xs text-gray-500">{resident.nik}</p>
                                    </div>
                                    <span className={`rounded-full px-2 py-1 text-xs ${
                                        resident.status === 'active' 
                                            ? 'bg-green-100 text-green-800' 
                                            : 'bg-gray-100 text-gray-800'
                                    }`}>
                                        {resident.status}
                                    </span>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Recent Transactions */}
                    <div className="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <h3 className="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                            Transaksi Terbaru
                        </h3>
                        <div className="space-y-3">
                            {recentTransactions.slice(0, 5).map((transaction) => (
                                <div key={transaction.id} className="flex items-center justify-between">
                                    <div>
                                        <p className="text-sm font-medium">{transaction.description}</p>
                                        <p className="text-xs text-gray-500">{formatDate(transaction.transaction_date)}</p>
                                    </div>
                                    <span className={`text-sm font-semibold ${
                                        transaction.type === 'income' ? 'text-green-600' : 'text-red-600'
                                    }`}>
                                        {transaction.type === 'income' ? '+' : '-'}{formatCurrency(transaction.amount)}
                                    </span>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Recent Letters */}
                    <div className="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <h3 className="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                            Surat Terbaru
                        </h3>
                        <div className="space-y-3">
                            {recentLetters.slice(0, 5).map((letter) => (
                                <div key={letter.id} className="flex items-center justify-between">
                                    <div>
                                        <p className="text-sm font-medium">
                                            {getLetterTypeLabel(letter.letter_type)}
                                        </p>
                                        <p className="text-xs text-gray-500">{letter.resident.full_name}</p>
                                    </div>
                                    <div className="text-right">
                                        <p className="text-xs font-medium">{letter.letter_number}</p>
                                        <p className="text-xs text-gray-500">{formatDate(letter.issue_date)}</p>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                {/* Quick Actions */}
                <div className="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                    <h3 className="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                        Aksi Cepat
                    </h3>
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <a
                            href={route('residents.create')}
                            className="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700"
                        >
                            <span className="text-2xl">👤</span>
                            <div>
                                <p className="font-medium">Tambah Warga</p>
                                <p className="text-sm text-gray-500">Daftarkan warga baru</p>
                            </div>
                        </a>
                        <a
                            href={route('financial.create')}
                            className="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700"
                        >
                            <span className="text-2xl">💳</span>
                            <div>
                                <p className="font-medium">Input Keuangan</p>
                                <p className="text-sm text-gray-500">Catat transaksi</p>
                            </div>
                        </a>
                        <a
                            href={route('correspondence.create')}
                            className="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700"
                        >
                            <span className="text-2xl">📝</span>
                            <div>
                                <p className="font-medium">Buat Surat</p>
                                <p className="text-sm text-gray-500">Generate surat warga</p>
                            </div>
                        </a>
                        <a
                            href={route('residents.index')}
                            className="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700"
                        >
                            <span className="text-2xl">📊</span>
                            <div>
                                <p className="font-medium">Lihat Laporan</p>
                                <p className="text-sm text-gray-500">Data & statistik</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
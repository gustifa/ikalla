import React, { useState, useEffect } from 'react';
import {
  UserPlus, Search, CreditCard, Trash2, Edit, Zap, Filter, MapPin, Briefcase, LogOut, CheckCircle, Phone, ExternalLink
} from 'lucide-react';
import api from './api/axios';
import { showSuccess, showError, showConfirm } from './utils/alert';
import KartuAnggotaModal from './components/KartuAnggotaModal';
import AuthPage from './components/AuthPage';

const DAFTAR_ANGKATAN = Array.from({ length: 2026 - 1986 + 1 }, (_, i) => 1986 + i);

export default function App() {
  const [user, setUser] = useState(() => {
    const saved = localStorage.getItem('ikalla_user');
    return saved ? JSON.parse(saved) : null;
  });

  const [alumniList, setAlumniList] = useState([]);
  const [stats, setStats] = useState({ total_alumni: 0, total_aktif: 0 });
  const [loading, setLoading] = useState(false);

  const [search, setSearch] = useState('');
  const [filterAngkatan, setFilterAngkatan] = useState('');

  const [showFormModal, setShowFormModal] = useState(false);
  const [editData, setEditData] = useState(null);
  const [selectedKTA, setSelectedKTA] = useState(null);

  const [formData, setFormData] = useState({
    nama_lengkap: '', tahun_angkatan: '2026', konsentrasi_jurusan: 'Teknik Instalasi Tenaga Listrik',
    no_hp: '', email: '', pekerjaan: '', instansi_perusahaan: '', alamat_domisili: '', kota_domisili: '', foto: null,
  });

  const handleLogout = async () => {
    try { await api.post('/logout'); } catch (_) {}
    localStorage.removeItem('ikalla_token');
    localStorage.removeItem('ikalla_user');
    setUser(null);
  };

  const fetchData = async () => {
    if (!user) return;
    setLoading(true);
    try {
      const [resAlumni, resStats] = await Promise.all([
        api.get('/alumni', { params: { search, angkatan: filterAngkatan } }),
        api.get('/alumni/stats'),
      ]);
      setAlumniList(resAlumni.data.data);
      setStats(resStats.data);
    } catch (err) {
      if (err.response?.status === 401) handleLogout();
      else showError('Koneksi Terputus', 'Gagal mengambil data dari server Laravel.');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchData();
  }, [user, search, filterAngkatan]);

  if (!user) return <AuthPage onLoginSuccess={(u) => setUser(u)} />;

  const isAdmin = user.role === 'admin';
  const isPejabat = user.role === 'pejabat';
  const canManage = isAdmin || isPejabat;

  const handleOpenAdd = () => {
    setEditData(null);
    setFormData({
      nama_lengkap: '', tahun_angkatan: '2026', konsentrasi_jurusan: 'Teknik Instalasi Tenaga Listrik',
      no_hp: '', email: '', pekerjaan: '', instansi_perusahaan: '', alamat_domisili: '', kota_domisili: '', foto: null,
    });
    setShowFormModal(true);
  };

  const handleOpenEdit = (item) => {
    setEditData(item);
    setFormData({
      nama_lengkap: item.nama_lengkap, tahun_angkatan: item.tahun_angkatan,
      konsentrasi_jurusan: item.konsentrasi_jurusan || '', no_hp: item.no_hp || '',
      email: item.email || '', pekerjaan: item.pekerjaan || '',
      instansi_perusahaan: item.instansi_perusahaan || '', alamat_domisili: item.alamat_domisili || '',
      kota_domisili: item.kota_domisili || '', foto: null,
    });
    setShowFormModal(true);
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    const payload = new FormData();
    Object.keys(formData).forEach((k) => { if (formData[k] !== null) payload.append(k, formData[k]); });

    try {
      if (editData) {
        payload.append('_method', 'PUT');
        await api.post(`/alumni/${editData.id}`, payload);
        showSuccess('Tersimpan', 'Data alumni berhasil diperbarui.');
      } else {
        await api.post('/alumni', payload);
        showSuccess('Berhasil', 'Alumni baru ditambahkan ke database.');
      }
      setShowFormModal(false);
      fetchData();
    } catch (err) {
      showError('Gagal Menyimpan', err.response?.data?.message || 'Periksa kembali isian form.');
    }
  };

  const handleVerifikasi = async (item) => {
    const ok = await showConfirm('Verifikasi Anggota?', `Aktifkan status keanggotaan & KTA atas nama ${item.nama_lengkap}?`, 'Ya, Aktifkan');
    if (!ok) return;
    try {
      await api.patch(`/alumni/${item.id}/verifikasi`);
      showSuccess('Terverifikasi', 'Status KTA alumni kini AKTIF.');
      fetchData();
    } catch (_) {
      showError('Gagal', 'Tidak dapat memverifikasi anggota.');
    }
  };

  const handleDelete = async (item) => {
    const ok = await showConfirm('Hapus Permanen?', `Data ${item.nama_lengkap} akan dihapus dari sistem.`, 'Ya, Hapus');
    if (!ok) return;
    try {
      await api.delete(`/alumni/${item.id}`);
      showSuccess('Terhapus', 'Data alumni berhasil dihapus.');
      fetchData();
    } catch (_) {
      showError('Ditolak', 'Hanya Admin yang dapat menghapus data.');
    }
  };

  return (
    <div className="min-h-screen bg-slate-50 text-slate-800">
      <header className="sticky top-0 z-30 bg-slate-900 text-white shadow-md">
        <div className="mx-auto flex max-w-7xl flex-col justify-between gap-3 px-4 py-3.5 sm:flex-row sm:items-center sm:px-6 lg:px-8">
          <div className="flex items-center justify-between">
            <div className="flex items-center gap-3">
              <div className="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500 text-slate-900">
                <Zap className="h-5 w-5 fill-current" />
              </div>
              <div>
                <h1 className="text-base font-extrabold text-amber-400 sm:text-lg">IKALLA PORTAL</h1>
                <p className="text-[11px] text-slate-300">Lintas Angkatan 1986 – 2026</p>
              </div>
            </div>
            <button onClick={handleLogout} className="rounded-lg bg-red-600 p-2 text-white sm:hidden">
              <LogOut className="h-4 w-4" />
            </button>
          </div>

          <div className="flex flex-wrap items-center gap-2 sm:gap-3">
            <div className="rounded-xl bg-white/10 px-3 py-1.5 text-xs">
              <span className="font-bold">{user.name}</span>
              <span className="ml-2 rounded bg-amber-500/20 px-1.5 py-0.5 text-[10px] font-bold uppercase text-amber-300">
                {user.role}
              </span>
            </div>

            {canManage && (
              <>
                <a
                  href="http://localhost:8000/admin"
                  target="_blank"
                  rel="noreferrer"
                  className="flex items-center gap-1 rounded-xl bg-slate-800 px-3 py-2 text-xs font-semibold text-amber-400 ring-1 ring-amber-400/30 hover:bg-slate-700"
                >
                  <ExternalLink className="h-3.5 w-3.5" /> Panel Filament
                </a>
                <button
                  onClick={handleOpenAdd}
                  className="flex items-center gap-1.5 rounded-xl bg-amber-500 px-3.5 py-2 text-xs font-bold text-slate-900 hover:bg-amber-400"
                >
                  <UserPlus className="h-4 w-4" /> Tambah
                </button>
              </>
            )}

            <button
              onClick={handleLogout}
              className="hidden items-center gap-1.5 rounded-xl bg-red-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-red-700 sm:flex"
            >
              <LogOut className="h-4 w-4" /> Keluar
            </button>
          </div>
        </div>
      </header>

      <main className="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div className="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
          <div className="rounded-2xl border bg-white p-4 shadow-sm">
            <p className="text-xs font-medium text-slate-500">Total Alumni Terdata</p>
            <p className="mt-1 text-2xl font-extrabold text-slate-900">{stats.total_alumni} Orang</p>
          </div>
          <div className="rounded-2xl border bg-white p-4 shadow-sm">
            <p className="text-xs font-medium text-slate-500">KTA Aktif Terverifikasi</p>
            <p className="mt-1 text-2xl font-extrabold text-emerald-600">{stats.total_aktif} Anggota</p>
          </div>
          <div className="rounded-2xl border bg-white p-4 shadow-sm">
            <p className="text-xs font-medium text-slate-500">Cakupan Generasi</p>
            <p className="mt-1 text-2xl font-extrabold text-blue-700">1986 — 2026</p>
          </div>
        </div>

        <div className="mb-6 flex flex-col gap-3 rounded-2xl border bg-white p-4 shadow-sm md:flex-row">
          <div className="relative flex-1">
            <Search className="absolute left-3.5 top-3 h-4 w-4 text-slate-400" />
            <input
              type="text"
              placeholder="Cari nama, nomor anggota, instansi kerja, atau kota..."
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              className="w-full rounded-xl border border-slate-300 py-2.5 pl-10 pr-4 text-sm focus:border-blue-500 focus:outline-none"
            />
          </div>
          <div className="relative w-full md:w-64">
            <Filter className="absolute left-3.5 top-3 h-4 w-4 text-slate-400" />
            <select
              value={filterAngkatan}
              onChange={(e) => setFilterAngkatan(e.target.value)}
              className="w-full rounded-xl border border-slate-300 py-2.5 pl-10 pr-4 text-sm focus:border-blue-500 focus:outline-none"
            >
              <option value="">Semua Angkatan (1986–2026)</option>
              {DAFTAR_ANGKATAN.map((th) => <option key={th} value={th}>Angkatan {th}</option>)}
            </select>
          </div>
        </div>

        {loading ? (
          <div className="py-12 text-center text-sm text-slate-500">Memuat direktori alumni...</div>
        ) : (
          <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            {alumniList.map((item) => {
              const isOwn = user.alumni?.id === item.id;
              const canPrint = canManage || (isOwn && item.status_verifikasi === 'aktif');
              const canEdit = isAdmin || isOwn;

              return (
                <div key={item.id} className="flex flex-col justify-between overflow-hidden rounded-2xl border bg-white shadow-sm">
                  <div>
                    <div className="flex items-center justify-between bg-slate-900 px-3.5 py-2 text-[11px] text-white">
                      <span className="font-mono text-amber-400">{item.nomor_anggota}</span>
                      <span className="rounded bg-blue-600 px-2 py-0.5 font-bold">Angk. {item.tahun_angkatan}</span>
                    </div>

                    <div className="p-4">
                      <div className="flex items-center gap-3">
                        <img src={item.foto_url} alt={item.nama_lengkap} className="h-12 w-12 rounded-full border-2 border-amber-400 object-cover" />
                        <div className="min-w-0">
                          <h3 className="truncate text-sm font-bold text-slate-900">{item.nama_lengkap}</h3>
                          <p className="truncate text-xs text-slate-500">{item.konsentrasi_jurusan}</p>
                        </div>
                      </div>

                      <div className="mt-3 space-y-1.5 text-xs text-slate-600">
                        <div className="flex items-center gap-2">
                          <Briefcase className="h-3.5 w-3.5 shrink-0 text-slate-400" />
                          <span className="truncate">{item.pekerjaan || '-'} {item.instansi_perusahaan ? `• ${item.instansi_perusahaan}` : ''}</span>
                        </div>
                        <div className="flex items-center gap-2">
                          <MapPin className="h-3.5 w-3.5 shrink-0 text-slate-400" />
                          <span className="truncate">{item.kota_domisili || '-'}</span>
                        </div>
                        <div className="flex items-center gap-2">
                          <Phone className="h-3.5 w-3.5 shrink-0 text-slate-400" />
                          <span className="truncate">{item.no_hp || '-'}</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div className="flex items-center justify-between border-t bg-slate-50 px-3 py-2.5">
                    {canPrint ? (
                      <button
                        onClick={() => setSelectedKTA(item)}
                        className="flex items-center gap-1.5 rounded-lg bg-blue-600 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-blue-700"
                      >
                        <CreditCard className="h-3.5 w-3.5" /> Cetak KTA
                      </button>
                    ) : (
                      <span className="text-[11px] font-medium text-amber-600">
                        {item.status_verifikasi === 'pending' ? 'Menunggu Verifikasi' : 'KTA Terproteksi'}
                      </span>
                    )}

                    <div className="flex items-center gap-1">
                      {canManage && item.status_verifikasi === 'pending' && (
                        <button onClick={() => handleVerifikasi(item)} className="rounded-lg p-1.5 text-emerald-600 hover:bg-emerald-100" title="Aktifkan KTA">
                          <CheckCircle className="h-4 w-4" />
                        </button>
                      )}
                      {canEdit && (
                        <button onClick={() => handleOpenEdit(item)} className="rounded-lg p-1.5 text-slate-600 hover:bg-slate-200" title="Edit">
                          <Edit className="h-4 w-4" />
                        </button>
                      )}
                      {isAdmin && (
                        <button onClick={() => handleDelete(item)} className="rounded-lg p-1.5 text-red-600 hover:bg-red-100" title="Hapus">
                          <Trash2 className="h-4 w-4" />
                        </button>
                      )}
                    </div>
                  </div>
                </div>
              );
            })}
          </div>
        )}
      </main>

      {showFormModal && (
        <div className="fixed inset-0 z-40 flex items-center justify-center overflow-y-auto bg-black/60 p-4 backdrop-blur-sm">
          <div className="my-8 w-full max-w-2xl rounded-2xl bg-white p-5 shadow-2xl sm:p-6">
            <h2 className="mb-4 border-b pb-3 text-base font-bold sm:text-lg">
              {editData ? 'Perbarui Data Alumni' : 'Tambah Alumni Baru'}
            </h2>
            <form onSubmit={handleSubmit} className="grid grid-cols-1 gap-3 sm:grid-cols-2">
              <input
                type="text" required placeholder="Nama Lengkap & Gelar *" value={formData.nama_lengkap}
                onChange={(e) => setFormData({ ...formData, nama_lengkap: e.target.value })}
                className="rounded-xl border px-3 py-2 text-sm sm:col-span-2"
              />
              <select
                value={formData.tahun_angkatan}
                onChange={(e) => setFormData({ ...formData, tahun_angkatan: e.target.value })}
                className="rounded-xl border px-3 py-2 text-sm"
              >
                {DAFTAR_ANGKATAN.map((th) => <option key={th} value={th}>Angkatan {th}</option>)}
              </select>
              <input
                type="text" placeholder="Konsentrasi / Jurusan" value={formData.konsentrasi_jurusan}
                onChange={(e) => setFormData({ ...formData, konsentrasi_jurusan: e.target.value })}
                className="rounded-xl border px-3 py-2 text-sm"
              />
              <input
                type="text" required placeholder="No. HP / WhatsApp *" value={formData.no_hp}
                onChange={(e) => setFormData({ ...formData, no_hp: e.target.value })}
                className="rounded-xl border px-3 py-2 text-sm"
              />
              <input
                type="email" placeholder="Email" value={formData.email}
                onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                className="rounded-xl border px-3 py-2 text-sm"
              />
              <input
                type="text" placeholder="Pekerjaan / Jabatan" value={formData.pekerjaan}
                onChange={(e) => setFormData({ ...formData, pekerjaan: e.target.value })}
                className="rounded-xl border px-3 py-2 text-sm"
              />
              <input
                type="text" placeholder="Instansi / Perusahaan" value={formData.instansi_perusahaan}
                onChange={(e) => setFormData({ ...formData, instansi_perusahaan: e.target.value })}
                className="rounded-xl border px-3 py-2 text-sm"
              />
              <input
                type="text" required placeholder="Kota Domisili *" value={formData.kota_domisili}
                onChange={(e) => setFormData({ ...formData, kota_domisili: e.target.value })}
                className="rounded-xl border px-3 py-2 text-sm"
              />
              <input
                type="file" accept="image/*"
                onChange={(e) => setFormData({ ...formData, foto: e.target.files[0] })}
                className="rounded-xl border px-3 py-1.5 text-xs"
              />
              <textarea
                rows="2" required placeholder="Alamat Domisili Lengkap *" value={formData.alamat_domisili}
                onChange={(e) => setFormData({ ...formData, alamat_domisili: e.target.value })}
                className="rounded-xl border px-3 py-2 text-sm sm:col-span-2"
              />
              <div className="mt-2 flex justify-end gap-2 sm:col-span-2">
                <button type="button" onClick={() => setShowFormModal(false)} className="rounded-xl border px-4 py-2 text-sm">Batal</button>
                <button type="submit" className="rounded-xl bg-blue-600 px-5 py-2 text-sm font-semibold text-white">Simpan</button>
              </div>
            </form>
          </div>
        </div>
      )}

      <KartuAnggotaModal alumni={selectedKTA} onClose={() => setSelectedKTA(null)} />
    </div>
  );
}
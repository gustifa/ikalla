import React, { useState } from 'react';
import { Zap, LogIn, UserPlus } from 'lucide-react';
import api from '../api/axios';
import { showSuccess, showError } from '../utils/alert';

const DAFTAR_ANGKATAN = Array.from({ length: 2026 - 1986 + 1 }, (_, i) => 1986 + i);

export default function AuthPage({ onLoginSuccess }) {
  const [isRegister, setIsRegister] = useState(false);
  const [loading, setLoading] = useState(false);
  const [loginData, setLoginData] = useState({ email: '', password: '' });
  const [regData, setRegData] = useState({
    nama_lengkap: '', email: '', password: '', password_confirmation: '',
    tahun_angkatan: '2026', konsentrasi_jurusan: 'Teknik Instalasi Tenaga Listrik',
    no_hp: '', pekerjaan: '', instansi_perusahaan: '', alamat_domisili: '', kota_domisili: '',
  });

  const handleLogin = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      const res = await api.post('/login', loginData);
      localStorage.setItem('ikalla_token', res.data.token);
      localStorage.setItem('ikalla_user', JSON.stringify(res.data.user));
      showSuccess('Selamat Datang', `Halo, ${res.data.user.name}`);
      onLoginSuccess(res.data.user);
    } catch (err) {
      showError('Login Gagal', err.response?.data?.message || 'Periksa email dan password Anda.');
    } finally {
      setLoading(false);
    }
  };

  const handleRegister = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      const res = await api.post('/register-alumni', regData);
      localStorage.setItem('ikalla_token', res.data.token);
      localStorage.setItem('ikalla_user', JSON.stringify(res.data.user));
      showSuccess('Pendaftaran Berhasil', 'Menunggu verifikasi Admin/Pejabat untuk cetak KTA.');
      onLoginSuccess(res.data.user);
    } catch (err) {
      showError('Gagal Mendaftar', err.response?.data?.message || 'Periksa kelengkapan data Anda.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 p-4">
      <div className="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div className="bg-slate-900 p-6 text-center text-white">
          <div className="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500 text-slate-900">
            <Zap className="h-7 w-7 fill-current" />
          </div>
          <h1 className="text-xl font-extrabold text-amber-400">PORTAL ALUMNI IKALLA</h1>
          <p className="mt-1 text-xs text-slate-300">Ikatan Alumni Listrik Lintas Angkatan (1986–2026)</p>
        </div>

        <div className="grid grid-cols-2 border-b bg-slate-50 text-sm font-semibold">
          <button
            type="button"
            onClick={() => setIsRegister(false)}
            className={`py-3 ${!isRegister ? 'border-b-2 border-blue-600 bg-white text-blue-600' : 'text-slate-500'}`}
          >
            Masuk
          </button>
          <button
            type="button"
            onClick={() => setIsRegister(true)}
            className={`py-3 ${isRegister ? 'border-b-2 border-blue-600 bg-white text-blue-600' : 'text-slate-500'}`}
          >
            Daftar Alumni
          </button>
        </div>

        <div className="p-5 sm:p-6">
          {!isRegister ? (
            <form onSubmit={handleLogin} className="space-y-4">
              <div>
                <label className="mb-1 block text-xs font-semibold text-slate-700">Email</label>
                <input
                  type="email" required value={loginData.email}
                  onChange={(e) => setLoginData({ ...loginData, email: e.target.value })}
                  className="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"
                />
              </div>
              <div>
                <label className="mb-1 block text-xs font-semibold text-slate-700">Password</label>
                <input
                  type="password" required value={loginData.password}
                  onChange={(e) => setLoginData({ ...loginData, password: e.target.value })}
                  className="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"
                />
              </div>
              <button
                type="submit" disabled={loading}
                className="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 py-2.5 text-sm font-bold text-white hover:bg-blue-700"
              >
                <LogIn className="h-4 w-4" /> {loading ? 'Memproses...' : 'Masuk ke Portal'}
              </button>
            </form>
          ) : (
            <form onSubmit={handleRegister} className="max-h-[65vh] space-y-3 overflow-y-auto pr-1">
              <input
                type="text" required placeholder="Nama Lengkap & Gelar *" value={regData.nama_lengkap}
                onChange={(e) => setRegData({ ...regData, nama_lengkap: e.target.value })}
                className="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
              />
              <div className="grid grid-cols-2 gap-2">
                <select
                  value={regData.tahun_angkatan}
                  onChange={(e) => setRegData({ ...regData, tahun_angkatan: e.target.value })}
                  className="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                >
                  {DAFTAR_ANGKATAN.map((th) => <option key={th} value={th}>Angkatan {th}</option>)}
                </select>
                <input
                  type="text" required placeholder="No. WhatsApp *" value={regData.no_hp}
                  onChange={(e) => setRegData({ ...regData, no_hp: e.target.value })}
                  className="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                />
              </div>
              <input
                type="email" required placeholder="Email Aktif *" value={regData.email}
                onChange={(e) => setRegData({ ...regData, email: e.target.value })}
                className="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
              />
              <div className="grid grid-cols-2 gap-2">
                <input
                  type="password" required minLength={6} placeholder="Password *" value={regData.password}
                  onChange={(e) => setRegData({ ...regData, password: e.target.value })}
                  className="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                />
                <input
                  type="password" required minLength={6} placeholder="Ulangi Password *" value={regData.password_confirmation}
                  onChange={(e) => setRegData({ ...regData, password_confirmation: e.target.value })}
                  className="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                />
              </div>
              <div className="grid grid-cols-2 gap-2">
                <input
                  type="text" placeholder="Pekerjaan / Jabatan" value={regData.pekerjaan}
                  onChange={(e) => setRegData({ ...regData, pekerjaan: e.target.value })}
                  className="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                />
                <input
                  type="text" placeholder="Instansi / Perusahaan" value={regData.instansi_perusahaan}
                  onChange={(e) => setRegData({ ...regData, instansi_perusahaan: e.target.value })}
                  className="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                />
              </div>
              <input
                type="text" required placeholder="Kota Domisili *" value={regData.kota_domisili}
                onChange={(e) => setRegData({ ...regData, kota_domisili: e.target.value })}
                className="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
              />
              <textarea
                rows="2" required placeholder="Alamat Domisili Lengkap *" value={regData.alamat_domisili}
                onChange={(e) => setRegData({ ...regData, alamat_domisili: e.target.value })}
                className="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
              />
              <button
                type="submit" disabled={loading}
                className="flex w-full items-center justify-center gap-2 rounded-xl bg-amber-500 py-2.5 text-sm font-bold text-slate-900 hover:bg-amber-400"
              >
                <UserPlus className="h-4 w-4" /> {loading ? 'Mendaftarkan...' : 'Daftar Sekarang'}
              </button>
            </form>
          )}
        </div>
      </div>
    </div>
  );
}
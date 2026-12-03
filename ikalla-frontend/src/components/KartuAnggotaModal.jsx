import React from 'react';
import { QRCodeSVG } from 'qrcode.react';
import { Printer, X, Zap } from 'lucide-react';

export default function KartuAnggotaModal({ alumni, onClose }) {
  if (!alumni) return null;

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-3 backdrop-blur-sm sm:p-4">
      <style>{`
        @media print {
          body * { visibility: hidden; }
          #printable-card, #printable-card * { visibility: visible; }
          #printable-card {
            position: fixed; left: 50%; top: 50%; transform: translate(-50%, -50%);
            width: 85.6mm; height: 54mm; box-shadow: none !important;
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
          }
        }
      `}</style>

      <div className="w-full max-w-md rounded-2xl bg-white p-4 shadow-2xl sm:p-6">
        <div className="mb-4 flex items-center justify-between border-b pb-3">
          <h3 className="text-base font-bold text-slate-800 sm:text-lg">Kartu Tanda Anggota IKALLA</h3>
          <button onClick={onClose} className="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100">
            <X className="h-5 w-5" />
          </button>
        </div>

        <div className="flex justify-center overflow-x-auto py-2">
          <div
            id="printable-card"
            className="relative h-[205px] w-[325px] shrink-0 overflow-hidden rounded-xl bg-gradient-to-br from-slate-900 via-blue-900 to-amber-600 p-4 text-white shadow-xl sm:h-[215px] sm:w-[340px]"
          >
            <div className="flex items-center justify-between border-b border-white/20 pb-2">
              <div className="flex items-center gap-2">
                <div className="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-500 text-slate-900">
                  <Zap className="h-4 w-4 fill-current" />
                </div>
                <div>
                  <h4 className="text-xs font-extrabold tracking-wider text-amber-400">IKALLA</h4>
                  <p className="text-[8px] text-slate-200">Ikatan Alumni Listrik Lintas Angkatan</p>
                </div>
              </div>
              <span className="rounded bg-white/15 px-2 py-0.5 text-[9px] font-bold">
                ANGKATAN {alumni.tahun_angkatan}
              </span>
            </div>

            <div className="mt-3 flex items-center gap-3">
              <img
                src={alumni.foto_url}
                alt={alumni.nama_lengkap}
                className="h-20 w-16 rounded-lg border-2 border-amber-400 bg-slate-800 object-cover"
              />
              <div className="min-w-0 flex-1">
                <p className="font-mono text-[10px] text-amber-300">{alumni.nomor_anggota}</p>
                <h5 className="truncate text-sm font-bold uppercase">{alumni.nama_lengkap}</h5>
                <p className="truncate text-[10px] text-slate-200">{alumni.konsentrasi_jurusan || 'Teknik Listrik'}</p>
                <p className="mt-1 truncate text-[10px] text-slate-300">Domisili: {alumni.kota_domisili}</p>
              </div>
              <div className="shrink-0 rounded-md bg-white p-1">
                <QRCodeSVG value={`${window.location.origin}/verify/${alumni.nomor_anggota}`} size={46} />
              </div>
            </div>

            <div className="mt-3 flex items-center justify-between border-t border-white/15 pt-1.5 text-[8px] text-slate-300">
              <span>Berlaku Seumur Hidup</span>
              <span className="font-semibold text-amber-300">SOLIDARITAS TANPA BATAS</span>
            </div>
          </div>
        </div>

        <div className="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end sm:gap-3">
          <button onClick={onClose} className="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 sm:w-auto">
            Tutup
          </button>
          <button
            onClick={() => window.print()}
            className="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto"
          >
            <Printer className="h-4 w-4" /> Cetak / Simpan PDF
          </button>
        </div>
      </div>
    </div>
  );
}
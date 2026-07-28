import { Link, router, usePage } from '@inertiajs/react';
import { FileCheck, GraduationCap, LayoutDashboard, LogOut } from 'lucide-react';
import type { PropsWithChildren } from 'react';

const nav = [['/admin', 'Monitoring Proses', LayoutDashboard], ['/admin/proposals', 'Verifikasi Proposal', FileCheck], ['/admin/nilai', 'Rilis Nilai Akhir', GraduationCap]] as const;

export default function AdminShell({children}: PropsWithChildren) {
    const {url} = usePage();
    return <div className="min-h-screen bg-[#F9F5FF] lg:flex"><aside className="flex w-full flex-col bg-[#4A1A60] text-white lg:sticky lg:top-0 lg:h-screen lg:w-60 lg:shrink-0"><div className="border-b border-white/10 px-5 py-6"><Link href="/admin" className="flex items-center justify-between gap-3"><span><b className="block leading-none">RAMA</b><small className="mt-1 block text-[9px] uppercase tracking-[.16em] text-white/45">Admin Prodi</small></span><div className="flex items-center gap-1.5"><img src="/asset/logo-gram.png" alt="Logo Gram" className="h-8 w-8 object-contain"/><img src="/asset/logo-iif.png" alt="Logo IIF" className="h-8 w-auto object-contain"/></div></Link></div><nav aria-label="Navigasi Admin Prodi" className="flex gap-1 overflow-x-auto p-3 lg:block lg:space-y-1 lg:py-5">{nav.map(([href,label,Icon])=>{const active=href==='/admin'?url===href:url.startsWith(href);return <Link key={href} href={href} className={`flex shrink-0 items-center gap-3 rounded-lg px-3 py-2.5 text-xs font-semibold ${active?'bg-[#702B8C] text-white':'text-white/60 hover:bg-white/10 hover:text-white'}`}><Icon size={16}/>{label}</Link>})}</nav><div className="border-t border-white/10 p-3 lg:mt-auto"><button type="button" onClick={()=>router.post('/logout')} className="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-xs font-semibold text-white/60 hover:bg-white/10 hover:text-white"><LogOut size={16}/>Keluar</button></div></aside><div className="min-w-0 flex-1">{children}</div></div>;
}

"use client"

import {
    LayoutDashboard,
    Users,
    ShieldCheck,
    Settings,
    LogOut,
    MoreHorizontal
} from "lucide-react"
import { Button } from "@/components/ui/button"

export default function DashboardLayout({
    children,
}: {
    children: React.ReactNode
}) {
    return (
        <div className="h-screen bg-slate-950 text-slate-200 font-sans selection:bg-indigo-500/30 overflow-hidden">
            {/* Background Orbs */}
            <div className="fixed inset-0 z-0 pointer-events-none overflow-hidden">
                <div className="absolute top-[-10%] right-[-5%] w-[30%] h-[30%] bg-indigo-600/20 rounded-full blur-[120px]" />
                <div className="absolute bottom-[20%] left-[-5%] w-[25%] h-[25%] bg-purple-600/20 rounded-full blur-[100px]" />
            </div>

            <div className="relative z-10 flex flex-col lg:flex-row h-screen">

                {/* Sidebar - Desktop */}
                <aside className="hidden lg:flex w-72 flex-col border-r border-white/10 bg-black/20 backdrop-blur-3xl h-full p-6 shrink-0">
                    <div className="flex items-center gap-3 mb-10 px-2">
                        <div className="h-10 w-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                            <span className="text-xl font-bold text-white">O</span>
                        </div>
                        <span className="text-2xl font-bold text-white tracking-tight">Orkardtech</span>
                    </div>

                    <nav className="space-y-1 flex-1">
                        <Button variant="ghost" className="w-full justify-start gap-3 h-11 bg-white/5 text-white hover:bg-white/10">
                            <LayoutDashboard size={20} className="text-indigo-400" />
                            <span>Dashboard</span>
                        </Button>
                        <Button variant="ghost" className="w-full justify-start gap-3 h-11 text-slate-400 hover:text-white hover:bg-white/5">
                            <Users size={20} />
                            <span>ຜູ້ໃຊ້ (Users)</span>
                        </Button>
                        <Button variant="ghost" className="w-full justify-start gap-3 h-11 text-slate-400 hover:text-white hover:bg-white/5">
                            <ShieldCheck size={20} />
                            <span>ສິດທິການເຂົ້າເຖິງ</span>
                        </Button>
                        <Button variant="ghost" className="w-full justify-start gap-3 h-11 text-slate-400 hover:text-white hover:bg-white/5">
                            <Settings size={20} />
                            <span>ຕັ້ງຄ່າ</span>
                        </Button>
                    </nav>

                    <div className="mt-auto pt-6 border-t border-white/10 space-y-4">
                        <div className="flex items-center gap-3 px-2 py-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-colors cursor-pointer group">
                            <div className="h-10 w-10 rounded-full bg-gradient-to-br from-slate-700 to-slate-900 border border-white/20 flex items-center justify-center">
                                <span className="text-xs font-bold text-white">AD</span>
                            </div>
                            <div className="flex-1 overflow-hidden">
                                <p className="text-sm font-semibold text-white truncate">Administrator</p>
                                <p className="text-xs text-slate-500 truncate">admin@orkardtech.com</p>
                            </div>
                            <LogOut size={16} className="text-slate-500 group-hover:text-red-400 transition-colors" />
                        </div>
                    </div>
                </aside>

                {/* Mobile Nav */}
                <div className="lg:hidden flex items-center justify-between p-4 bg-slate-900/50 backdrop-blur-xl border-b border-white/10 shrink-0">
                    <div className="flex items-center gap-2">
                        <div className="h-8 w-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                            <span className="text-sm font-bold text-white">A</span>
                        </div>
                        <span className="font-bold text-white">Orkardtech</span>
                    </div>
                    <Button variant="ghost" size="icon" className="text-white">
                        <MoreHorizontal />
                    </Button>
                </div>

                {/* Dynamic Content Main Area */}
                <main className="flex-1 p-4 md:p-8 lg:p-10 space-y-8 overflow-y-auto">
                    {children}
                </main>
            </div>
        </div>

    )
}

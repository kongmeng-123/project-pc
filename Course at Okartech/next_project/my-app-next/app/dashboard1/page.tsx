"use client"

import { useState } from "react"
import {
  Users,
  TrendingUp,
  Clock,
  Plus,
  Search,
  Bell,
  MoreHorizontal,
  Download,
  Mail
} from "lucide-react"
import { Button } from "@/components/ui/button"
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from "@/components/ui/card"
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table"
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"

// ຂໍ້ມູນຕົວຢ່າງ
const users = [
  { id: 1, name: "ສົມສັກ ວົງດາລາ", email: "somsak@email.com", role: "Admin", status: "Active", lastActive: "2 min ago", initials: "SV" },
  { id: 2, name: "ນາງ ວິໄລ ແກ້ວ", email: "vilai@email.com", role: "Editor", status: "Pending", lastActive: "5 hours ago", initials: "NK" },
  { id: 3, name: "ພອນໄຊ ດາລາ", email: "phonsay@email.com", role: "Viewer", status: "Inactive", lastActive: "3 days ago", initials: "PD" },
  { id: 4, name: "ມາລີ ວັນນະວົງ", email: "maly@email.com", role: "Editor", status: "Active", lastActive: "Just now", initials: "MV" },
]

function StatCard({
  title,
  value,
  trend,
  icon: Icon,
  color,
}: {
  title: string
  value: string
  trend: string
  icon: any
  color: string
}) {
  return (
    <Card className="bg-white/5 border-white/10 backdrop-blur-xl hover:bg-white/[0.08] transition-all group duration-300">
      <CardContent className="p-6">
        <div className="flex items-center justify-between mb-4">
          <div className={`p-3 rounded-2xl ${color} bg-opacity-10 group-hover:scale-110 transition-transform duration-300`}>
            <Icon className={`h-6 w-6 ${color.replace('bg-', 'text-')}`} />
          </div>
          <div className="flex items-center gap-1 text-emerald-400 text-xs font-semibold bg-emerald-400/10 px-2 py-1 rounded-full">
            <TrendingUp className="h-3 w-3" />
            Trend: {trend}
          </div>
        </div>
        <div>
          <p className="text-sm font-medium text-slate-400 mb-1">{title}</p>
          <h3 className="text-3xl font-bold text-white tracking-tight">{value}</h3>
        </div>
      </CardContent>
    </Card>
  )
}

export default function DashboardPage() {
  const [open, setOpen] = useState(false)
  const [search, setSearch] = useState("")

  return (
    <div className="space-y-8 animate-in fade-in duration-700">

      {/* Top Header */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h2 className="text-3xl font-bold text-white tracking-tight">Dashboard Overview</h2>
          <p className="text-slate-400 mt-1 italic">Welcome back! Here's what's happening with your workspace today.</p>
        </div>

        <div className="flex items-center gap-3">
          <div className="relative group">
            <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500 group-focus-within:text-indigo-400 transition-colors" />
            <Input
              placeholder="ຄົ້ນຫາ..."
              className="pl-10 w-full md:w-64 bg-white/5 border-white/10 text-white focus-visible:ring-indigo-500/50 rounded-xl"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
            />
          </div>
          <Button variant="outline" size="icon" className="relative bg-white/5 border-white/10 text-white rounded-xl">
            <Bell size={18} />
            <span className="absolute top-2 right-2 h-2 w-2 bg-indigo-500 rounded-full border-2 border-slate-900" />
          </Button>
        </div>
      </div>

      {/* Stats Grid */}
      <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
        <StatCard
          title="ຜູ້ໃຊ້ທັງໝົດ (Total Users)"
          value="12,842"
          trend="+12.5%"
          icon={Users}
          color="bg-indigo-500"
        />
        <StatCard
          title="ລາຍຮັບລວມ (Gross Revenue)"
          value="₭ 485.2M"
          trend="+8.2%"
          icon={TrendingUp}
          color="bg-purple-500"
        />
        <StatCard
          title="ຄຳສັ່ງລໍຖ້າ (Active Sessions)"
          value="1,429"
          trend="+4.3%"
          icon={Clock}
          color="bg-emerald-500"
        />
      </div>

      {/* Main Table Card */}
      <Card className="bg-white/5 border-white/10 backdrop-blur-xl shadow-2xl overflow-hidden rounded-2xl">
        <CardHeader className="p-6 md:p-8 border-b border-white/5 flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div>
            <CardTitle className="text-xl font-bold text-white flex items-center gap-2">
              <Users className="text-indigo-400 h-5 w-5" />
              ລາຍຊື່ຜູ້ໃຊ້ໃນລະບົບ
            </CardTitle>
            <CardDescription className="text-slate-400">ຈັດການ ແລະ ຕິດຕາມສະຖານະຂອງຜູ້ໃຊ້ທັງໝົດ.</CardDescription>
          </div>

          <div className="flex items-center gap-2">
            <Button variant="outline" className="bg-white/5 border-white/10 text-white hover:bg-white/10 rounded-xl gap-2 h-10">
              <Download size={16} />
              Export Data
            </Button>

            <Dialog open={open} onOpenChange={setOpen}>
              <DialogTrigger asChild>
                <Button className="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-600/20 gap-2 h-10 px-5 transition-all active:scale-95">
                  <Plus size={18} />
                  ເພີ່ມຜູ້ໃຊ້ໃໝ່
                </Button>
              </DialogTrigger>

              <DialogContent className="bg-slate-900 border-white/10 text-white max-w-md backdrop-blur-3xl overflow-hidden">
                <DialogHeader>
                  <DialogTitle className="text-2xl font-bold">ເພີ່ມຜູ້ໃຊ້ໃໝ່</DialogTitle>
                  <DialogDescription className="text-slate-400">
                    ກະລຸນາປ້ອນຂໍ້ມູນຜູ້ໃຊ້ໃໝ່ໃຫ້ຄົບຖ້ວນເພື່ອສ້າງບັນຊີໃນລະບົບ.
                  </DialogDescription>
                </DialogHeader>

                <div className="space-y-5 py-4">
                  <div className="grid grid-cols-2 gap-4">
                    <div className="space-y-2">
                      <Label className="text-slate-300">ຊື່</Label>
                      <Input className="bg-white/5 border-white/10 text-white focus-visible:ring-indigo-500/50" placeholder="ຊື່" />
                    </div>
                    <div className="space-y-2">
                      <Label className="text-slate-300">ນາມສະກຸນ</Label>
                      <Input className="bg-white/5 border-white/10 text-white focus-visible:ring-indigo-500/50" placeholder="ນາມສະກຸນ" />
                    </div>
                  </div>
                  <div className="space-y-2">
                    <Label className="text-slate-300">ອີເມລ</Label>
                    <div className="relative">
                      <Mail className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" />
                      <Input className="pl-10 bg-white/5 border-white/10 text-white focus-visible:ring-indigo-500/50" type="email" placeholder="example@mail.com" />
                    </div>
                  </div>
                  <div className="space-y-2">
                    <Label className="text-slate-300">ບົດບາດ</Label>
                    <select className="w-full h-10 rounded-md bg-white/5 border border-white/10 text-white px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500/50">
                      <option value="admin">Admin</option>
                      <option value="editor">Editor</option>
                      <option value="viewer">Viewer</option>
                    </select>
                  </div>
                </div>

                <DialogFooter className="gap-3 sm:gap-0 border-t border-white/5 pt-6">
                  <Button variant="ghost" className="text-slate-400 hover:text-white" onClick={() => setOpen(false)}>
                    ຍົກເລີກ
                  </Button>
                  <Button className="bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl" onClick={() => setOpen(false)}>
                    ບັນທຶກຂໍ້ມູນ
                  </Button>
                </DialogFooter>
              </DialogContent>
            </Dialog>
          </div>
        </CardHeader>

        <CardContent className="p-0">
          <Table>
            <TableHeader className="bg-white/[0.02]">
              <TableRow className="border-white/5 hover:bg-transparent">
                <TableHead className="text-slate-400 font-semibold py-4 pl-8">User</TableHead>
                <TableHead className="text-slate-400 font-semibold py-4">Status</TableHead>
                <TableHead className="text-slate-400 font-semibold py-4">Role</TableHead>
                <TableHead className="text-slate-400 font-semibold py-4 text-right pr-8">Actions</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {users.map((user) => (
                <TableRow key={user.id} className="border-white/5 hover:bg-white/[0.03] transition-colors group">
                  <TableCell className="py-4 pl-8">
                    <div className="flex items-center gap-3">
                      <div className={`h-10 w-10 rounded-full bg-gradient-to-br border border-white/10 flex items-center justify-center text-xs font-bold shadow-sm shadow-black/40
                        ${user.id % 2 === 0 ? 'from-indigo-500 to-blue-600' : 'from-purple-500 to-pink-600'}`}>
                        {user.initials}
                      </div>
                      <div>
                        <p className="text-sm font-semibold text-white group-hover:text-indigo-400 transition-colors uppercase tracking-wide">{user.name}</p>
                        <p className="text-xs text-slate-500 italic">{user.email}</p>
                      </div>
                    </div>
                  </TableCell>
                  <TableCell className="py-4">
                    <div className={`inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                      ${user.status === 'Active' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' :
                        user.status === 'Pending' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' :
                          'bg-slate-500/10 text-slate-500 border border-slate-500/20'}`}>
                      <div className={`h-1.5 w-1.5 rounded-full ${user.status === 'Active' ? 'bg-emerald-400 animate-pulse' : user.status === 'Pending' ? 'bg-amber-400' : 'bg-slate-500'}`} />
                      {user.status}
                    </div>
                  </TableCell>
                  <TableCell className="py-4 font-medium text-slate-300">
                    {user.role}
                  </TableCell>
                  <TableCell className="py-4 text-right pr-8">
                    <div className="flex items-center justify-end gap-2">
                      <Button variant="ghost" size="icon" className="h-8 w-8 text-slate-500 hover:text-white hover:bg-white/10 rounded-lg transition-all">
                        <MoreHorizontal size={18} />
                      </Button>
                    </div>
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>

          <div className="p-4 md:p-6 border-t border-white/5 flex items-center justify-between bg-white/[0.01]">
            <p className="text-xs text-slate-500">Showing 1 to 4 of 12 users</p>
            <div className="flex items-center gap-2">
              <Button variant="ghost" size="sm" className="text-slate-400 hover:text-white" disabled>Previous</Button>
              <div className="h-8 w-8 rounded-lg bg-indigo-600 flex items-center justify-center text-xs font-bold text-white shadow-lg shadow-indigo-600/20">1</div>
              <Button variant="ghost" size="sm" className="text-slate-400 hover:text-white">Next</Button>
            </div>
          </div>
        </CardContent>
      </Card>

    </div>
  )
}
"use client"

import { useState } from "react"
import Image from "next/image"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import {
  Card,
  CardContent,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@/components/ui/card"
import { Eye, EyeOff, Mail, Lock, ArrowRight, Github, Chrome } from "lucide-react"

export default function LoginPage() {
  const [email, setEmail] = useState("")
  const [password, setPassword] = useState("")
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const [showPassword, setShowPassword] = useState(false)

  async function handleLogin() {
    setError(null)

    if (!/\S+@\S+\.\S+/.test(email)) {
      setError("ອີເມລບໍ່ຖືກຕ້ອງ")
      return
    }

    if (password.length < 6) {
      setError("ລະຫັດຜ່ານຕ້ອງຢູ່ໃນ 6 ຕົວອັກສອນຂຶ້ນໄປ")
      return
    }

    try {
      setLoading(true)
      // Replace with real auth call
      await new Promise((r) => setTimeout(r, 1000))
      console.log("Login:", email)
    } catch (e) {
      setError("ການເຂົ້າສູ່ລະບົບຜິດພາດ")
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="min-h-screen w-full flex overflow-hidden bg-slate-950 font-sans selection:bg-indigo-500/30">
      {/* Background Orbs */}
      <div className="fixed inset-0 z-0 pointer-events-none opacity-40">
        <div className="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-600/30 rounded-full blur-[120px]" />
        <div className="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-600/30 rounded-full blur-[120px]" />
      </div>

      <div className="relative z-10 w-full flex flex-col md:flex-row">
        {/* Left Side: Visuals & Text */}
        <div className="relative hidden w-1/2 lg:flex flex-col justify-between p-12 text-white border-r border-white/10 bg-black/20 backdrop-blur-3xl overflow-hidden">
          <div className="absolute inset-0 z-0">
            <Image
              src="/bg-login.jpeg"
              alt="Premium Background"
              fill
              className="object-cover opacity-60 mix-blend-screen scale-105 animate-pulse-slow"
              priority
            />
          </div>

          <div className="relative z-10">
            <div className="flex items-center gap-2 mb-8 group cursor-default">
              <div className="h-10 w-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:scale-110 transition-transform duration-300">
                <span className="text-xl font-bold">O</span>
              </div>
              <span className="text-2xl font-bold tracking-tight">Orkardtech</span>
            </div>

            <div className="space-y-4 max-w-md">
              <h1 className="text-5xl font-extrabold tracking-tight leading-tight bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">
                Manage your projects with ease.
              </h1>
              <p className="text-lg text-slate-400">
                The most powerful platform for modern developers to build, deploy, and scale their applications.
              </p>
            </div>
          </div>

          <div className="relative z-10">
            <div className="p-6 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md">
              <blockquote className="space-y-4">
                <p className="text-slate-300 italic leading-relaxed">
                  This platform has completely transformed how we handle our workflows. The speed and intuitiveness are unmatched.
                </p>
                <footer className="flex items-center gap-3">
                  <div className="h-10 w-10 rounded-full bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center">
                    <span className="text-xs font-bold text-indigo-300">SC</span>
                  </div>
                  <div>
                    <div className="text-sm font-semibold text-white">Sarah Chen</div>
                    <div className="text-xs text-slate-500">Senior Architect @ TechFlow</div>
                  </div>
                </footer>
              </blockquote>
            </div>
          </div>
        </div>

        {/* Right Side: Login Form */}
        <div className="w-full lg:w-1/2 flex items-center justify-center p-6 md:p-12 relative overflow-y-auto">
          <div className="w-full max-w-md space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-1000 ease-out">
            <div className="text-center lg:text-left">
              <div className="lg:hidden flex justify-center mb-6">
                <div className="h-12 w-12 rounded-2xl bg-gradient-to-br from-indigo-50 to-purple-100 flex items-center justify-center shadow-xl shadow-indigo-500/20 overflow-hidden">
                  <div className="h-full w-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                    <span className="text-2xl font-bold text-white">A</span>
                  </div>
                </div>
              </div>
              <h2 className="text-3xl font-bold text-white tracking-tight">ຍິນດີຕ້ອນຮັບສູ່ລະບົບ</h2>
              <p className="mt-2 text-slate-400">ກະລຸນາປ້ອນຂໍ້ມູນເພື່ອເຂົ້າສູ່ລະບົບບັນຊີຂອງທ່ານ</p>
            </div>

            <Card className="bg-white/5 border-white/10 backdrop-blur-xl shadow-2xl overflow-hidden">
              <CardHeader className="sr-only">
                <CardTitle>ເຂົ້າສູ່ລະບົບ</CardTitle>
              </CardHeader>

              <CardContent className="pt-8 space-y-6">
                <form
                  onSubmit={(e) => {
                    e.preventDefault()
                    handleLogin()
                  }}
                  className="space-y-5"
                >
                  {error && (
                    <div className="rounded-xl bg-red-500/10 border border-red-500/20 p-4 text-sm text-red-400 flex items-center gap-3 transition-all">
                      <div className="h-2 w-2 rounded-full bg-red-500 animate-pulse" />
                      {error}
                    </div>
                  )}

                  <div className="space-y-2">
                    <Label htmlFor="email" className="text-slate-300 font-medium ml-1">ອີເມລ</Label>
                    <div className="relative group">
                      <Mail className="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-500 group-focus-within:text-indigo-400 transition-colors" />
                      <Input
                        id="email"
                        type="email"
                        placeholder="you@example.com"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                        className="pl-10 h-11 bg-white/5 border-white/10 text-white placeholder:text-slate-600 focus-visible:ring-indigo-500/50 hover:border-white/20 transition-all"
                        aria-invalid={!!error}
                      />
                    </div>
                  </div>

                  <div className="space-y-2">
                    <div className="flex items-center justify-between ml-1">
                      <Label htmlFor="password" className="text-slate-300 font-medium">ລະຫັດຜ່ານ</Label>
                      <a href="#" className="text-xs text-indigo-400 hover:text-indigo-300 transition-colors">ລືມລະຫັດ?</a>
                    </div>
                    <div className="relative group">
                      <Lock className="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-500 group-focus-within:text-indigo-400 transition-colors" />
                      <Input
                        id="password"
                        type={showPassword ? "text" : "password"}
                        placeholder="••••••••"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        className="pl-10 pr-12 h-11 bg-white/5 border-white/10 text-white placeholder:text-slate-600 focus-visible:ring-indigo-500/50 hover:border-white/20 transition-all"
                      />
                      <button
                        type="button"
                        onClick={() => setShowPassword((s) => !s)}
                        className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-white transition-colors"
                        aria-label={showPassword ? "Hide password" : "Show password"}
                      >
                        {showPassword ? <EyeOff size={18} /> : <Eye size={18} />}
                      </button>
                    </div>
                  </div>

                  <Button
                    className="w-full h-12 mt-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-600/20 active:scale-[0.98] transition-all"
                    type="submit"
                    disabled={loading}
                  >
                    {loading ? (
                      <div className="flex items-center gap-2">
                        <div className="h-4 w-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                        <span>ກຳລັງເຂົ້າສູ່ລະບົບ...</span>
                      </div>
                    ) : (
                      <div className="flex items-center gap-2">
                        <span>ເຂົ້າສູ່ລະບົບ</span>
                        <ArrowRight size={18} />
                      </div>
                    )}
                  </Button>

                  <div className="relative my-6">
                    <div className="absolute inset-0 flex items-center">
                      <div className="w-full border-t border-white/10"></div>
                    </div>
                    <div className="relative flex justify-center text-xs uppercase">
                      <span className="bg-slate-950 px-2 text-slate-500">ຫຼື ເຂົ້າດ້ວຍ</span>
                    </div>
                  </div>

                  <div className="grid grid-cols-2 gap-4">
                    <Button
                      variant="outline"
                      className="bg-white/5 border-white/10 text-white hover:bg-white/10 hover:text-white h-11 transition-all"
                      type="button"
                      onClick={() => alert("Google Login")}
                    >
                      <Chrome className="mr-2 h-4 w-4" />
                      Google
                    </Button>
                    <Button
                      variant="outline"
                      className="bg-white/5 border-white/10 text-white hover:bg-white/10 hover:text-white h-11 transition-all"
                      type="button"
                      onClick={() => alert("GitHub Login")}
                    >
                      <Github className="mr-2 h-4 w-4" />
                      GitHub
                    </Button>
                  </div>
                </form>
              </CardContent>

              <CardFooter className="flex justify-center border-t border-white/5 pt-6 pb-8 bg-white/[0.02]">
                <p className="text-sm text-slate-400">
                  ບໍ່ມີບັນຊີ?{" "}
                  <a className="text-indigo-400 font-semibold hover:text-indigo-300 transition-colors" href="#">
                    ລົງທະບຽນຟຣີ
                  </a>
                </p>
              </CardFooter>
            </Card>

            <p className="text-center text-xs text-slate-500 px-6">
              ໂດຍການສ້າງບັນຊີ, ທ່ານຍອມຮັບ <a href="#" className="underline underline-offset-4 hover:text-slate-300">ເງື່ອນໄຂການໃຫ້ບໍລິການ</a> ແລະ <a href="#" className="underline underline-offset-4 hover:text-slate-300">ນະໂຍບາຍຄວາມເປັນສ່ວນຕົວ</a> ຂອງພວກເຮົາ.
            </p>
          </div>
        </div>
      </div>
    </div>
  )
}
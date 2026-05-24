"use client";
import { useState, useEffect } from "react";
import { User, UserFormData } from "@/types/user";

export default function UserFormModal({ isOpen, onClose, onSave, editingUser }: any) {
    const [form, setForm] = useState<UserFormData>({ firstName: "", lastName: "", email: "", password: "" });
    const [warning, setwarning] = useState({
        firstName: { message: 'First name is required', isAlert: false },
        email: { message: 'Email is required', isAlert: false },
        password: { message: 'Password is required', isAlert: false }
    });

    useEffect(() => {
        if (editingUser) {
            setForm({ firstName: editingUser.firstName, lastName: editingUser.lastName, email: editingUser.email, password: undefined });
        }
    }, [editingUser, setForm])

    const handleSave = () => {
        setwarning(
            {
                firstName: { message: 'First name is required', isAlert: false },
                email: { message: 'Email is required', isAlert: false },
                password: { message: 'Password is required', isAlert: false }
            }
        )
        if (!form.firstName) {
            return setwarning((prev) => ({ ...prev, firstName: { ...prev.firstName, isAlert: true } }));
        }
        if (!form.email) {
            return setwarning((prev) => ({ ...prev, email: { ...prev.email, isAlert: true } }));
        }
        if (!form.email.includes("@")) {
            return setwarning((prev) => ({ ...prev, email: { message: "Email is invalid, email must contain @ symbol", isAlert: true } }));
        }
        if (!form.password && !editingUser) {
            return setwarning((prev) => ({ ...prev, password: { ...prev.password, isAlert: true } }));
        }
        if (form.password && form.password.length < 6) {
            return setwarning((prev) => ({ ...prev, password: { message: "Password must be at least 6 characters", isAlert: true } }));
        }
        onSave(form);
    }

    if (!isOpen) return null;

    return (
        <div className="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <form className="bg-slate-900 border border-white/10 p-8 rounded-3xl w-full max-w-md shadow-2xl">
                <h2 className="text-2xl font-bold text-white mb-6">{editingUser ? "Edit User" : "Create New User"}</h2>
                <div className="space-y-4">
                    <input className="w-full p-4 bg-white/5 border border-white/10 rounded-xl text-white outline-none focus:border-indigo-500" placeholder="First Name" value={form.firstName} onChange={e => setForm({ ...form, firstName: e.target.value })} />
                    {
                        warning.firstName.isAlert && <p className="text-red-400 text-sm">{warning.firstName.message}</p>
                    }
                    <input className="w-full p-4 bg-white/5 border border-white/10 rounded-xl text-white outline-none focus:border-indigo-500" placeholder="Last Name" value={form.lastName} onChange={e => setForm({ ...form, lastName: e.target.value })} />
                    <input className="w-full p-4 bg-white/5 border border-white/10 rounded-xl text-white outline-none focus:border-indigo-500" type="email" placeholder="Email" value={form.email} onChange={e => setForm({ ...form, email: e.target.value })} />
                    {
                        warning.email.isAlert && <p className="text-red-400 text-sm">{warning.email.message}</p>
                    }
                    <input className="w-full p-4 bg-white/5 border border-white/10 rounded-xl text-white outline-none focus:border-indigo-500" type="password" placeholder={editingUser ? "New Password (Optional)" : "Password"} onChange={e => setForm({ ...form, password: e.target.value })} />
                    {
                        warning.password.isAlert && <p className="text-red-400 text-sm">{warning.password.message}</p>
                    }
                </div>
                <div className="flex gap-4 mt-8">
                    <button type="button" onClick={onClose} className="flex-1 p-3 bg-white/5 text-white rounded-xl hover:bg-white/10">Cancel</button>
                    <button type="button" onClick={handleSave} className="flex-1 p-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-500">Save</button>
                </div>
            </form>
        </div>
    );
}
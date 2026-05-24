"use client";

import page from "@/app/dashboard/page";
import Pagination from "@/components/Pagination";
import UserFormModal from "@/components/ui/UserFormModal";
import { useUsers } from "@/context/UserContext";
import { User, UserFormData } from "@/types/user";
import { useEffect, useState } from "react";
export default function UsersPage() {
    const [modal, setModal] = useState({ open: false, user: null as User | null })

    const { users, fetchUsers, saveUser, deleteUser } = useUsers();


    useEffect(() => {
        fetchUsers();
    }, [fetchUsers]);

    const _saveUser = async (userData: UserFormData) => {
        await saveUser(userData, modal.user?.id);
        setModal({ open: false, user: null });
    }

    const _deleteUser = async (id: number) => {
        // if (!confirm(`are you sure delete this user ${id}`)) return
        alert("delete success!")
        await deleteUser(id)
            
    }

    return (
        <div className="p-10 text-white min-w-full mx-auto">
            <div className="flex justify-between items-center mb-10">
                <div>
                    <h1 className="text-3xl font-bold">User Management</h1>
                    <p className="text-white">Manage your system users and permissions.</p>
                </div>
                <button onClick={() => setModal({ open: true, user: null })} className="bg-indigo-600 hover:bg-indigo-500 px-6 py-3 rounded-2xl font-bold transition-all shadow-lg shadow-indigo-600/20">
                    + Add User
                </button>
            </div>
             <Pagination totalPages={3}></Pagination>
            <div className="bg-white/5 border border-white/10 rounded-3xl overflow-hidden backdrop-blur-xl">
                <table className="w-full text-left">
                    <thead className="bg-white/5 text-white text-sm uppercase tracking-wider">
                        <tr>
                            <th className="p-5">Member</th>
                            <th className="p-5">Email</th>
                            <th className="p-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {users.map((u: User) => (
                            <tr key={u.id} className="hover:bg-white/[0.02] transition-colors group">
                                <td className="p-5">
                                    <div className="font-semibold text-white group-hover:text-indigo-400">{u.firstName} {u.lastName}</div>
                                </td>
                                <td className="p-5 text-white">{u.email}</td>
                                <td className="p-5 text-right space-x-2">
                                    <button className="text-xs font-bold uppercase text-indigo-400 hover:text-white" onClick={() => setModal({ open: true, user: u })}>Edit</button>
                                    <button className="text-xs font-bold uppercase text-red-400 hover:text-white" onClick={()=>_deleteUser(u.id)}>Delete</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            <UserFormModal
                isOpen={modal.open}
                onSave={_saveUser}
                onClose={() => setModal({ open: false, user: null })}
                editingUser={modal.user} />
        </div>
    );
}
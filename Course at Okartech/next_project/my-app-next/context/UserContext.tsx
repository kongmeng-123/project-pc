// context/UserContext.tsx
"use client";
import { createContext, ReactNode, useCallback, useContext, useState } from "react";
import { User, UserFormData } from "@/types/user";
import { userService } from "@/services/userService";

const UserContext = createContext<{
    users: User[],
    fetchUsers: () => Promise<void>,
    saveUser: (userData: UserFormData) => Promise<void>
    deleteUser: (id:number) => Promise<void>
}>(null!);

export function UserProvider({ children }: { children: ReactNode }) {
    const [users, setUsers] = useState<User[]>([]);

    const fetchUsers = useCallback(async () => {
        const data = await userService.getAll();
        setUsers(data);
    }, []);

    const saveUser = async (userData: UserFormData, id?: number) => {
        if (id) {
            const updateUser = await userService.update(id, userData);
            setUsers((prev) => prev.map((user) => user.id !== id ? user : updateUser));
            return;
        }

        const newUser = await userService.create(userData);
        // fetchUsers();
        setUsers((prev) => [...prev, newUser]);
  };
  
  const deleteUser = async (id: number) => {
    await userService.delete(id);
    setUsers((prev) => prev.filter((u)=> u.id !== id))
  }



    return <UserContext.Provider value={{ users, fetchUsers, saveUser, deleteUser }}>{children}</UserContext.Provider>;
}

export const useUsers = () => useContext(UserContext);
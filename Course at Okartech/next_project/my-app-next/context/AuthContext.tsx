"use client";
import React, { createContext, useContext, useEffect, useState } from "react";
import { authService } from "@/services/authService";
import { LoginCredentials } from "@/types/auth";
import { User } from "@/types/user";

const AuthContext = createContext<{ user: User|null,isAuth: boolean, loginAction : (creadentials: LoginCredentials) => Promise<void> } >(null!);
export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [isAuth, setIsauth] = useState(false)

  const [user, setUser] = useState<User | null>(null);
  
  const loginAction = async (credentials: LoginCredentials) => {
    const data = await authService.login(credentials);
    const authData = { ...data.user, token: data.access_token };
    setUser(authData);
    setIsauth(true)
    localStorage.setItem("auth_data", JSON.stringify(authData));
  };

  useEffect(() => {
    const userData = localStorage.getItem("auth_data")
    if (userData && isAuth) {
      const parsed = JSON.parse(userData)
      setUser(parsed)
      setIsauth(true)
    }
  }, [isAuth])
  
  
  return <AuthContext.Provider value={{ user, loginAction, isAuth }}>{children}</AuthContext.Provider>;
  
}
export const useAuth = () => useContext(AuthContext);

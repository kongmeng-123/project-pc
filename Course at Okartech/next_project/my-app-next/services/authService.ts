import { apiClient } from "./apiClient";
import { LoginCredentials, AuthResponse } from "@/types/auth";

export const authService = {
  login: (data: LoginCredentials): Promise<AuthResponse> => 
    apiClient("/auth/login", { method: "POST", body: JSON.stringify(data) }),
};

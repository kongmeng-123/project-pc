import { User } from "./user";

// types/auth.ts
export interface LoginCredentials {
  email: string;
  password: string;
}
export interface AuthResponse {
  access_token: string;
  user: User;
}

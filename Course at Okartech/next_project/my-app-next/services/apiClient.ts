const BASE_URL = "http://localhost:3000";
export const apiClient = async (path: string, options: any = {}) => {
  const saved = localStorage.getItem("auth_data");
  const token = saved ? JSON.parse(saved).token : null;
  const headers = { 
    "Content-Type": "application/json", 
    ...(token && { "Authorization": `Bearer ${token}` }), 
    ...options.headers 
  };
  const res = await fetch(`${BASE_URL}${path}`, { ...options, headers });
  if (!res.ok) {
    const err = await res.json();
    throw new Error(err.message || "Error");
  }
  return res.json();
};

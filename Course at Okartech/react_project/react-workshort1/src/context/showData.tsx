import { createContext, useContext, useState, type ReactNode } from "react";

interface showType {
    showData: string;
    setShowData: (data: string) => void;
}

const showContext = createContext<showType | undefined>(undefined)



export function ShowDataProvider({ children }: { children: ReactNode }) {
    const [showData, setShowData] = useState<string >("0")

    return (
        <showContext.Provider value={{ showData, setShowData }}>
            {children}
        </showContext.Provider>
    )
}

export const useShowData = () => {
    const context = useContext(showContext)
    if (!context) throw new Error("useShowData must be used within menuProvider")
    return context
}
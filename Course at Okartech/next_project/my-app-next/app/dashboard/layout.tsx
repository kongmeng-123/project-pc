import Sidebar from "@/component/Sidebar";

function Dashboard({
    children,
}: Readonly<{
    children: React.ReactNode;
}>) {
    return (
        <div style={{ display: 'flex' }} className="bg-sky-400">
            <Sidebar />
            {children}
        </div>
    );
}

export default Dashboard 
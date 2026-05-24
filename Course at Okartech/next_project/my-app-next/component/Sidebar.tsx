import Link from "next/link"

function Sidebar() {
    return <>
        <div className="h-[88vh] w-56 bg-sky-700 text-white p-3"> 
            <ul className="flex flex-col gap-2"> 
                <li className="bg-sky-900 p-2 rounded-lg hover:scale-95"><Link href={"http://192.168.56.1:3000/dashboard"}>Dashboard</Link></li>
                <li className="bg-sky-900 p-2 rounded-lg hover:scale-95">Product</li>
                <li className="bg-sky-900 p-2 rounded-lg hover:scale-95"><Link href={"http://192.168.56.1:3000/dashboard/posts"}>Posts</Link></li>
                <li className="bg-sky-900 p-2 rounded-lg hover:scale-95"><Link href={"http://192.168.56.1:3000/dashboard/profile"}>Profile</Link></li>
            </ul>
        </div>
    </>
}

export default Sidebar 
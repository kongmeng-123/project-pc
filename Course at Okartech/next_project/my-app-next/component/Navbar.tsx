import { Link } from "lucide-react"

function Navbar() {
    return <div className="bg-white">
        <ul className="flex bg-black text-white h-15 p-4 items-center justify-end gap-4">

            <li className="hover:text-gray-500" style={{cursor: "pointer"}}>Home</li> 
            <li className="hover:text-gray-500" style={{cursor: "pointer"}}>About</li> 
            <li className="hover:text-gray-500 hover:cursor-pointer">Contact</li>
        </ul>
    </div>
}


export default Navbar
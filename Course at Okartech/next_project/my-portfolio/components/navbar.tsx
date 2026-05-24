import Link from "next/link"
import { IoCodeWorkingSharp } from "react-icons/io5";
import { MdOutlineSettingsPhone } from "react-icons/md";

export const Navbar = () => {
    return <>
        <div className="h-15 w-full  flex justify-between items-center px-6 py-2">
            <div className="flex space-x-4 items-center text-2xl"><IoCodeWorkingSharp /><span className="font-medium">Kongmeng</span></div>
            <nav>
                <ul className="flex space-x-3">
                    <li><Link href={"/homePage"}>Home</Link></li>
                    <li><Link href={"/skill"}>Skill</Link></li>
                    <li><Link href={"#"}>Projects</Link></li>
                    <li><Link href={"#"}>Services</Link></li>
                    <li><Link href={"#"}>Contact</Link></li>
                </ul>
                
            </nav>
            <div><Link href={"#"}><MdOutlineSettingsPhone title="Call me" className="text-2xl"/></Link></div>
       </div>
    </>
}
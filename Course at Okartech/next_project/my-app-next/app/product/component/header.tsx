import Link from "next/link";

function Header() {
    return <>
        <div className="flex justify-between bg-green-400 items-center p-4">
            <div className="logo flex gap-2 items-center">
                <img src="https://th.bing.com/th/id/OIP.-u0PVMDbAf1Q7aI6ZHjlYgHaHa?w=168&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" alt="logo" className="h-10 w-10"/>
                <h2>logo</h2>
            </div>

            <div>
                <ul className="flex gap-2">
                    <li className="hover:text-blue-800"><Link href={"./" }>Home</Link></li>
                    <li className="hover:text-blue-800"><Link href={"../product/about"}>About</Link></li>
                    <li className="hover:text-blue-800"><Link href={"../product/contact"}>Contact</Link></li>
                    <li className="hover:text-blue-800"><Link href={"../product/1234wffj"}>Dynamic</Link></li>
                </ul>
            </div>
            
        </div>
    </>
}

export default Header
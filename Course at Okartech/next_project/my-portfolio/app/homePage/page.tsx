import Link from "next/link"
import { IoMdStar } from "react-icons/io";
import { FaReact } from "react-icons/fa";
import { RiNextjsFill } from "react-icons/ri";
import { RiJavascriptLine } from "react-icons/ri";
import { RiTailwindCssFill } from "react-icons/ri";
import "../globals.css"
import Image from "next/image";

const HomePage = () => {
    return <>
        <div className="home-page h-auto w-full flex text-white">
            {/* description */}
            <div className="w-1/2 h-[91vh]  p-15">
                <div className="h-12 w-full b-s-color flex items-center rounded-full p-3">
                       <p className="flex space-x-2 items-center"><IoMdStar className="text-2xl text-yellow-400"/> <span>Next developer live in vientiane of Lao</span></p>
                </div>

                <div className="h-40 w-full my-10 ">
                    <h1 className="text-5xl mb-15 font-medium">Next.js developer portfolio</h1>
                    <p>building modern, scalable web application with Next.js and cuttin-edge technologies</p>
                </div>
                <div className="mb-16">
                    <Link href={"#"}><button className="p-2 b-m-color rounded-2xl">Contact Now</button></Link>
                </div>

                <div className="flex h-40 justify-between">
                    <div className="w-1/5">
                        <h2 className="text-3xl mb-6 t-s-color">1+</h2>
                        <h4>year</h4>
                        <span>experience</span>
                    </div>
                    <span className="h-full w-1 b-th-color"></span>

                    <div className="w-1/3 pl-4">
                        <h2 className="text-3xl mb-6 t-s-color">3+</h2>
                        <span>Project conpleted</span>
                    </div>
                    <span className="h-full w-1  b-th-color"></span>

                    <div className="w-1/3 pl-4">
                        <h2 className="text-3xl mb-6 t-s-color">10+</h2>
                        <span>Technologies</span>
                    </div>
                    <span className="h-full w-1  b-th-color"></span>


                    <div className="w-1/5 pl-4">
                        <h2 className="text-3xl mb-6 t-s-color">95%</h2>
                        <span>client satisfaction</span>
                    </div>
                    <hr />
                </div>

            </div>


            {/* image */}
            <div className="w-1/2 h-[91vh] py-4">
                <div className="max-w-120 h-full m-auto relative rounded-2xl overflow-hidden shadow-2xs p-2">
                     <div className="h-[120vh] w-40 b-s-color  absolute ml-[160px] top-[-70px] animate-spin [animation-duration:4s] z-1 "></div>
                     <Image src="/kongmeng_profile.jpeg" alt="test" height={900} width={900} className="rounded-2xl z-10 absolute"/>

                <div className="flex space-x-4 backdrop-blur-lg text-2xl p-4 t-s-color absolute bottom-2 left-2 rounded-lg z-10">
                    <Link href={"https://react.dev/"}><FaReact /></Link>
                    <Link href={"https://nextjs.org/"}><RiNextjsFill /></Link>
                    <Link href={"https://www.javascripttutorial.net/"}><RiJavascriptLine /></Link>
                    <Link href={"https://tailwindcss.com/"}><RiTailwindCssFill /></Link>
                </div>
                </div>

            </div>
        </div>
    </>
}

export default HomePage
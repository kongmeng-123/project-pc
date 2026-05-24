import Image from "next/image"
import "../globals.css"
import { RiJavascriptLine, RiNextjsFill, RiTailwindCssFill } from "react-icons/ri"
import { FaCss3, FaReact } from "react-icons/fa"
import { ImHtmlFive2 } from "react-icons/im"
export default function Skill() {
    return <>
        <div className="aboutPage h-[91vh] w-full b-m-color flex">
            {/* image  */}
            
            <div className="w-1/2 h-full  flex flex-col justify-evenly items-center relative ">
                <div className="flex w-full px-20 justify-between">
                    <div><ImHtmlFive2 className="text-7xl text-orange-400 animate-pulse" /></div>
                    <div><FaCss3 className="text-7xl text-blue-500 animate-bounce" /></div>
                    <div><RiJavascriptLine className="text-7xl text-amber-300 animate-bounce"/></div>
                </div>
                <div className=" flex justify-center items-center relative">
                    <div className="image-in-about h-60 w-60 bg-green-400 rounded-full animate-pulse">
                    
                    </div>
                    <div className="absolute w-60 h-60 bg-black rounded-full overflow-hidden flex justify-center items-center ">
                        <RiNextjsFill className="text-9xl text-white" />
                    </div>
                </div>
                <div className="flex space-x-4 w-80  justify-between">
                    <div><FaReact className="text-7xl text-sky-500 animate-spin [animation-duration:6s]" /></div>
                    <div><RiTailwindCssFill className="text-7xl text-sky-500 animate-pulse" /></div>
                </div>
                
            </div>
            {/* description */}
            <div className="w-1/2 h-full p-20">
                <h1>My Project</h1>
                <div className="flex flex-col space-y-4">
                    <div className="h-20 w-full flex space-x-4 ">
                        <div className="h-full w-40">
                            <Image src="/bg-1.jpg" alt="image" height={100} width={120} className="h-full"></Image>
                        </div>
                        <div>
                            <h2>Next js project</h2>
                            <p>next js is framework of javascript use build front-end and back-end</p>
                        </div>
                    </div>
                    <div className="h-20 w-full flex space-x-4 ">
                        <div className="h-full w-40">
                            <Image src="/bg-1.jpg" alt="image" height={100} width={120} className="h-full"></Image>
                        </div>
                        <div>
                            <h2>Next js project</h2>
                            <p>next js is framework of javascript use build front-end and back-end</p>
                        </div>
                    </div>
                    <div className="h-20 w-full flex space-x-4 ">
                        <div className="h-full w-40">
                            <Image src="/bg-1.jpg" alt="image" height={100} width={120} className="h-full"></Image>
                        </div>
                        <div>
                            <h2>Next js project</h2>
                            <p>next js is framework of javascript use build front-end and back-end</p>
                        </div>
                    </div>
                    <div className="h-20 w-full flex space-x-4 ">
                        <div className="h-full w-40">
                            <Image src="/bg-1.jpg" alt="image" height={100} width={120} className="h-full"></Image>
                        </div>
                        <div>
                            <h2>Next js project</h2>
                            <p>next js is framework of javascript use build front-end and back-end</p>
                        </div>
                    </div>
                    <div className="h-20 w-full flex space-x-4 ">
                        <div className="h-full w-40">
                            <Image src="/bg-1.jpg" alt="image" height={100} width={120} className="h-full"></Image>
                        </div>
                        <div>
                            <h2>Next js project</h2>
                            <p>next js is framework of javascript use build front-end and back-end</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </>
}
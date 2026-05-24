import Link from "next/link";
import Image from "next/image";
import Header from "../component/header";
import Footer from "../component/footer";
import MyImage from "../image/myimage.jpg"

function About () {
    return (
        <>  
            <Header />
            <div className="flex bg-green-100 py-32 px-10 gap-10 items-center ">
                <div className="rounded-full overflow-hidden h-80 w-80 shadow-lg">
                    <Image 
                        src={MyImage}
                        alt="my image"
                        
                        className="w-full h-108"
                    />
                </div>
                <div>
                    <h1 className="text-4xl font-bold text-gray-950">About me</h1>
                    <p>
                        My name is <b>kongmeng thor</b>, now I study at 
                        <b> National University Of Lao, Faculty Natural Science, Department Web Development</b><br />
                        
                    </p>
                    <ul className="mt-4">
                        <h2 className="font-bold text-2xl">My skill</h2>
                        <li>HTML</li>
                        <li>CSS</li>
                        <li>JAVASCRIPT</li>
                        <li>TAILWIND</li>
                        <li>GITHUB</li>
                    </ul>
                </div>
            </div>
            <Footer></Footer>
        </>
    );
}

export default About;
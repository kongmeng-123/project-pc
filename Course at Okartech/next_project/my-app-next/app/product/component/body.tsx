function Body() {
    return <>
        <div className="bg-green-100 text-center p-4">
            
            <h1 className="text-4xl">Welcome to my first website design by Next.js</h1>
            <p>we learn many thing in us course like :</p>
            <ul className="text-left font-bold flex w-full justify-center gap-6 my-5">
                <li>Html</li>
                <li>Css</li>
                <li>Javascript</li>
                <li>React</li>
                <li>Next</li>
                
            </ul>
            <div className="hero-image h-72 my-4 px-40 w-full flex justify-center gap-6">
                
                <div className="w-160 h-full bg-white rounded-lg flex justify-center">
                    <img src="https://th.bing.com/th/id/OIP.-u0PVMDbAf1Q7aI6ZHjlYgHaHa?w=168&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" alt="hero-image" className="h-full w-72"/>
                </div>
                <div className="w-160 h-full bg-white rounded-lg flex justify-center">
                    <img src="https://th.bing.com/th/id/OIP.8pMEKbFJHsk6NLVI6F4dSgHaHa?w=180&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" alt="hero-image" className="h-full w-72"/>
                </div>
                
            </div>
            <div className="flex justify-around">
                <div className="image h-40 w-80 bg-white rounded-lg overflow-hidden px-8">
                    <img src="https://th.bing.com/th/id/OIP.rJlGRhc-aLapZKLwPzSfQAHaFm?w=261&h=197&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" alt="image " className="h-full w-full" />
                </div >
                <div className="image h-40 w-80 bg-white rounded-lg overflow-hidden px-8">
                    <img src="https://logowik.com/content/uploads/images/css-icon5555.logowik.com.webp" alt="image"  className="h-full w-full"/>
                </div>
                <div className="image h-40 w-80 bg-white rounded-lg overflow-hidden px-8">
                    <img src="https://tse2.mm.bing.net/th/id/OIP._qJjKK37MZWYxEJ6zjTBtwAAAA?w=300&h=300&rs=1&pid=ImgDetMain&o=7&rm=3" alt="image"  className="h-full w-full"/>
                </div>
            </div>

        </div>
    </>
}

export default Body
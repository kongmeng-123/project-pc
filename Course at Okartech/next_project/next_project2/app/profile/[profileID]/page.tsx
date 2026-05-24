export default function Page() {
    
    return (
        <div className="bg-amber-200 md:flex px-6 md:px-2 relative">
            <div className="w-full md:w-[40%] h-auto md:h-[100vh] bg-sky-300 md:sticky top-0 overflow-scroll no-scrollbar">
                <div className="flex flex-col space-y-3 pr-2">
                    <div className="w-full h-32 bg-amber-100 rounded-2xl">

                        detail && context

                    </div>
                    <div className="w-full h-32 bg-amber-100 rounded-2xl">
                        highlight

                    </div>
                    <div className="w-full h-32 bg-amber-100 rounded-2xl">
                        photos

                    </div>
                </div>
            </div>
            <div className="w-full md:w-[60%] bg-blue-600 h-[150vh]">post</div>
        </div>
    )
}

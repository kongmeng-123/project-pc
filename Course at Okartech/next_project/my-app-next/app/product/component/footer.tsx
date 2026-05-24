function Footer () {
    return (
        <>
            <div className="bg-gray-100 p-4">
                <div className="flex justify-between">
                    <div>
                        <form className="h-auto w-120 gap-2 items-center">
                            <label className="text-lg" htmlFor="message">Send message :</label>  <br />
                            <textarea name="message" id="message" className="bg-gray-300 p-1 rounded-lg"></textarea> <br />
                            <button className="bg-green-200 rounded-lg p-1 hover:bg-green-300 active:bg-green-400">Send</button>

                        </form>
                        
                    </div>
                    <div>
                        <p> <b>tel</b> : 020 78928459</p>
                        <p><b>Email</b> : kongmengthor@gmial.com</p>
                        <p><b>address</b> : dong dok, xaythani, veintaine</p>
                    </div>
                </div>
                <h3 className="text-center py-2">CopyRight 2026</h3>
            </div>
            
        </>
    );
}

export default Footer;

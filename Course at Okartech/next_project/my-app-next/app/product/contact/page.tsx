import Footer from "../component/footer";
import Header from "../component/header";

function Contact () {
    return (
        <>
            <Header></Header>
            <div className="h-auto w-full bg-green-100 flex justify-center">
                <form action="#" className="h-120 w-[50vw] bg-green-300 my-10 p-4 rounded-lg">
                    <h1 className="text-3xl font-bold mb-10">Contact me</h1>
                    <div>
                        <label htmlFor="name">Name :</label><br />
                        <input type="text" placeholder="Enter name" id="name" className="bg-amber-50 p-1"/>
                    </div>
                    <div>
                        <label htmlFor="email">Email :</label><br />
                        <input type="text" placeholder="Enter email" id="email" className="bg-amber-50 p-1"/>
                    </div>
                    <div>
                        <label htmlFor="message">Messae :</label><br />
                        <textarea name="message" id="message" className="bg-amber-50 w-full h-40 p-2 rounded-lg"></textarea>
                    </div>
                    <button className="bg-gray-100 p-1 rounded-md mt-4 hover:bg-gray-200 shadow-xl">Submit</button>
                </form>
            </div>
            <Footer></Footer>
        </>
    );
}

export default Contact

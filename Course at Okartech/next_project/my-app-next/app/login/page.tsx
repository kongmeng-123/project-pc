"use client"
import Link from "next/link";
import image from "./bg-login.jpeg";
import Image from "next/image";
import { CiMail } from "react-icons/ci";
import { IoLockClosedOutline } from "react-icons/io5";
import { FcGoogle } from "react-icons/fc";
import { FaGithub } from "react-icons/fa";
import { FaArrowRightLong } from "react-icons/fa6";
import {url} from "inspector";
import { useState } from "react";
import { useAuth } from "@/context/AuthContext";
import { useRouter } from "next/navigation";

const Login = () => {
    const router = useRouter()
    const { loginAction } = useAuth();
    const [form, setForm] = useState({ email: "", password: "" })
    

    const handdleLogin = async (e: React.FormEvent) => {
        const email = form.email as string
        const password = form.password as string
        e.preventDefault();
        await loginAction({ email, password });
        router.push("/dashboard1");
        alert("Login successful!")
    }

    return (
        <>
            <div className="flex h-[100vh] bg-login">
                <div className=" w-1/2 h-full bg-[url(/bg-login.jpeg)] text-white" style={{backgroundSize: "cover"}}>
                    {/* <Image src={"/bg-login.jpeg"} alt="image" fill/> */}
                    <div className="flex flex-col justify-between p-10 h-full">
                        <div>
                            <div className="logo">Orkardtech</div>
                            <h1 className="text-4xl font-bold my-8">
                                Manage your project <br /> with ease.
                            </h1>
                            <p>
                                The most powerful platform for modern developer to build, <br />
                                deplay, and scale their appliecation
                            </p>
                        </div>

                        <div>
                            <div className="blur-box p-5 w-full rounded-lg backdrop-blur-md">
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero esse temporibus</p>
                                <div className="account flex items-center space-x-2">
                                    <div className="h-10 w-10 rounded-full flex justify-center items-center text-lg bg-blue-500">SC</div>
                                    <div className="image flex flex-col justify-center">

                                        <div className="font-bold">sarah chen</div>
                                        <div className="flex font-thin">
                                            <h2>sarah chen</h2>
                                            <h4>senoir flow</h4>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* form login */}

                <div className="w-1/2 h-[100vh] flex justify-center items-center">
                    <div className=" h-160 p-4 flex flex-col justify-between shadow-2xl">
                        <div className="">
                            <h3 className="text-3xl">Welcome to login</h3>
                            <p>Please enter your information to access </p>
                        </div>
                        <form action="#" className="h-80">
                            <div>
                                <label htmlFor="email">Email</label> <br />
                                <CiMail className="relative top-7 left-2 text-xl"/>
                                <input type="text" placeholder="you@gmail.com" id="email" className="border rounded-lg p-1 pl-8 w-full " onChange={(e) =>setForm({ ...form, email: e.target.value})} />
                            </div>

                            <div className="my-8">
                                <div className="flex w-full justify-between">
                                    <label htmlFor="password">Password</label>
                                    <Link href={"3"} className="hover:text-blue-500">forgot password</Link>

                                </div>
                                <IoLockClosedOutline className="relative top-7 left-2 text-xl"/>
                                <input type="password" placeholder="password" id="password" className="border rounded-lg p-1 pl-8 w-full" onChange={(e) =>setForm({ ...form, password: e.target.value})} />
                            </div>

                            <button type="submit" className="bg-gradient-to-r from-indigo-500 hover:from-indigo-400 to-pink-300 hover:to-pink-200 w-full my-3 h-10 rounded-md flex justify-center items-center space-x-2" onClick={handdleLogin}><span>Login</span> <FaArrowRightLong /></button>

                            <hr />
                            <div className="login-otherway flex w-full space-x-2 px-10 mt-10">
                                <div className=" flex h-12 bg-blue-300 hover:bg-blue-200 rounded-md w-full justify-center items-center space-x-2"><FcGoogle /><span>Google</span></div>
                                <div className=" flex h-12 bg-gray-300 hover:bg-gray-200 rounded-md w-full justify-center items-center space-x-2"><FaGithub /><span>Github</span></div>
                            </div>

                            <div className="regester w-full text-center mt-4">
                                <div>
                                    haven't accont
                                    <Link href={"#"} className="text-sky-500 ml-2 hover:text-sky-600">
                                        regester
                                    </Link>
                                </div>
                            </div>
                        </form>
                        <div>Lorem ipsum dolor sit amet consectetur adipisicing elit. Harum, voluptates.</div>
                    </div>
                </div>
            </div>
        </>
    );
};

export default Login;

// 'use client'

import { post } from "@/types/post";
import Link from "next/link";


const fetchList = async (): Promise<post[]> => {
    const res = await fetch('https://jsonplaceholder.typicode.com/posts');
    return res.json();
}

const PostList = async () => {
    const posts = await fetchList();
    return <>
        <div style={{ display: 'flex', flexDirection: 'column', gap: 10, padding: 20, height: '88vh', overflow: 'auto' }} >
            <p>Post ({posts.length})</p>
            {
                posts.map((p) => <Link href={`posts/${p.id}`} key={p.id} className="bg-sky-200 mt-2 rounded-lg p-3 hover:scale-[0.98] hover:bg-sky-100">
                    <h2 style={{ fontSize: 20, color: 'blue' }}>{p.id}, {p.title}</h2>
                    <p>{p.body}</p>
                </Link>)
            }
        </div>
    </>
}

export default PostList
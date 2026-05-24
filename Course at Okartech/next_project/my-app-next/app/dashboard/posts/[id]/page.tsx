// import {post} from "@/types/post";

// const fetchPostDetails = async (id: number): Promise<post> => {
//     const res = await fetch(`https://jsonplaceholder.typicode.com/posts/${id}`);
//     return res.json();
// };

// const PostDetails = async ({params}: {params: Promise<{id: number}>}) => {
//     const {id} = await params;
//     const post = await fetchPostDetails(id);

//     return (
//         <div style={{display: "flex", flexDirection: "column", padding: 10}}>
//             <a>Post details ({post.id})</a>
//             <p style={{fontSize: 20, color: "orange", fontWeight: "bold"}}>{post.title}</p>
//             <p>{post.body}</p>
//         </div>
//     );
// };

// export default PostDetails;

// SEO Dynamic page

// app/posts/[id]/page.tsx

import { post } from "@/types/post";
import type { Metadata } from "next";

type Post = {
    id: number;
    title: string;
    body: string;
    userId: number;
};

async function getPost(id: string): Promise<Post> {
    const res = await fetch(
        `https://jsonplaceholder.typicode.com/posts/${id}`
    );
    return res.json();
}

// ============================================
// ✅ generateMetadata — SEO ແບບ Dynamic
// ============================================
export async function generateMetadata({
    params,
}: {
    params: Promise<{ id: string }>;
}): Promise<Metadata> {
    const { id } = await params;
    const post = await getPost(id); // ດຶງຂໍ້ມູນ post ມາໃຊ້ກັບ SEO

    return {
        // ✅ Title ຂອງໜ້າ (ສະແດງໃນ browser tab ແລະ Google)
        title: `Post #${post.id} - ${post.title}`,

        // ✅ Description (ສະແດງໃນ Google search result)
        description: post.body.slice(0, 160),

        // ✅ Open Graph — ສໍາລັບ share ໃນ Facebook, Line
        openGraph: {
            title: post.title,
            description: post.body.slice(0, 160),
            url: `https://myapp.com/posts/${post.id}`,
            type: "article",
        },

        // ✅ Twitter Card — ສໍາລັບ share ໃນ Twitter/X
        twitter: {
            card: "summary",
            title: post.title,
            description: post.body.slice(0, 160),
        },
    };
}

// ============================================
// Page Component (ບໍ່ປ່ຽນຫຍັງ)
// ============================================
export default async function PostDetailPage({
    params,
}: {
    params: Promise<{ id: string }>;
}) {
    const { id } = await params;
    const post = await getPost(id);

    return (
        <div className="max-w-2xl mx-auto p-6 ">
            <a
                href="/posts"
                className="text-blue-500 hover:underline mb-6 inline-block"
            >
                ← ກັບຄືນລາຍການ
            </a>

            <div className="bg-white rounded-2xl shadow-lg p-8">
                <span className="text-sm text-gray-400">Post #{post.id}</span>
                <h1 className="text-2xl font-bold mt-2 mb-4 capitalize">
                    {post.title}
                </h1>
                <hr className="mb-4" />
                <p className="text-gray-600 leading-relaxed">{post.body}</p>
                <div className="mt-6 text-sm text-gray-400">
                    👤 User ID: {post.userId}
                </div>
            </div>
        </div>
    );
}

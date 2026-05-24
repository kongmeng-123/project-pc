export const GET = async () => {
    return Response.json({ message: "hello world" })
};

export const POST = async (req: Request) => {
    const body = await req.json();
    return Response.json({message: "hello world: Method Post", ...body})
}
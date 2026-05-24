"use client"
import { useState } from "react"

function LikeButton() {
  // useState<number> — ລະບຸ type ຂອງ state
  const [count, setCount] = useState<number>(0)

  // ກຳນົດ return type ເປັນ void (ບໍ່ return ຫຍັງ)
  const handleLike = (): void => {
    setCount(count + 1)
  }

  // event parameter ມີ type MouseEvent
//   const handleLikeWithEvent = (e: React.MouseEvent<HTMLButtonElement>): void => {
//     e.preventDefault()
//     setCount(count + 1)
//   }

  return (
    <div className="bg-amber-300 flex flex-col justify-center w-80 items-center space-y-4">
      <p>❤️ {count} likes</p>
      <button onClick={handleLike} className="h-10 w-10 bg-blue-500 rounded-2xl">Like</button>
    </div>
  )
}

export default LikeButton
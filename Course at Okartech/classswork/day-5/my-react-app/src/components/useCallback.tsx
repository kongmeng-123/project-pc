import { useState, useCallback } from "react"

function UseCallbackExample() {
  const [count, setCount] = useState(0)

  const handleClick = useCallback(() => {
    console.log("Clicked")
  },[])

  return (
    <>
      <button onClick={() => setCount(count + 1)}>+</button>
      <button onClick={handleClick}>Log</button>
    </>
  )
}
 
export default UseCallbackExample
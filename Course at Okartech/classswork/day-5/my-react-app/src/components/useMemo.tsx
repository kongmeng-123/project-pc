import { useState, useMemo } from "react"

function UseMemoExample() {
  const [count, setCount] = useState(0)

  const double = useMemo(() => {
    console.log("Calculating...")
    return count * 2
  }, [count])

  return (
    <>
      <h2>{double}</h2>
      <button onClick={() => setCount(count + 1)}>+</button>
    </>
  )
}

export default UseMemoExample
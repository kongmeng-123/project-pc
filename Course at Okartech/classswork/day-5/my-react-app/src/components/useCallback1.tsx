import { useState, useCallback, memo } from "react"

// ✅ ຕ້ອງມີ memo ຫໍ່ Child
const LogButton = memo(({ onClick }) => {
    console.log("🔵 LogButton render!")
    return <button onClick={onClick}>Log</button>
})

function UseCallbackExample1() {
    const [count, setCount] = useState(0)
    console.log("🔴 Example render!")

    // ✅ ຕອນນີ້ useCallback ມີປະໂຫຍດ
    // ເພາະ LogButton ຈະເອົາ onClick ໄປປຽບທຽບ
    const handleClick = useCallback(() => {
        console.log("Clicked")
    }, [])

    return (
        <>
            <button onClick={() => setCount(count + 1)}>+ ({count})</button>
            <LogButton onClick={handleClick} /> {/* ✅ ສົ່ງໃຫ້ memo component */}
        </>
    )
}

export default UseCallbackExample1

// ກົດ "+" 3 ຄັ້ງ:
// 🔴 Example render!    ← render ໃໝ່ທຸກຄັ້ງ (ປົກກະຕິ)
// 🔵 LogButton render!  ← ປາກົດຄັ້ງດຽວ (ຕອນໂຫຼດ) ✅
// LogButton ບໍ່ render ໃໝ່ ເພາະ onClick ຍັງເປັນ function ດຽວກັນ
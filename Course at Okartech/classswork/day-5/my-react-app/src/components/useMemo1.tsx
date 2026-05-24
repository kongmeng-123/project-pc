import { useState, useMemo } from "react"

// ສ້າງຂໍ້ມູນ 10,000 ລາຍການ
const allProducts = Array.from({ length: 10000 }, (_, i) => ({
    id: i,
    name: `ສິນຄ້າ ${i}`,
    price: Math.random() * 1000000,
    category: ["ເກີບ", "ເສື້ອ", "ໂທລະສັບ"][i % 3]
}))

function UseMemoExample1() {
    const [search, setSearch] = useState("")
    const [minPrice, setMinPrice] = useState(0)
    const [darkMode, setDarkMode] = useState(false) // ← ປ່ຽນ darkMode ບໍ່ຄວນ filter ໃໝ່

    // ✅ useMemo ມີປະໂຫຍດຕ່ອນນີ້:
    // - ຂໍ້ມູນ 10,000 ລາຍການ = filter ໃຊ້ເວລາ
    // - ປ່ຽນ darkMode → ບໍ່ filter ໃໝ່ (search, minPrice ບໍ່ປ່ຽນ)
    const filtered = useMemo(() => {
        console.log("🔥 filter ລັນໃໝ່ — ໜັກ!")
        return allProducts.filter(p =>
            p.name.includes(search) &&
            p.price >= minPrice
        )
    }, [search, minPrice]) // ← darkMode ບໍ່ຢູ່ໃນ dependency ✅

    return (
        <div style={{ background: darkMode ? "#333" : "#fff" , color:"gray"}}>
            <button onClick={() => setDarkMode(!darkMode)}>
                ສະລັບ Theme  {/* ← ກົດອັນນີ້ = ບໍ່ filter ໃໝ່ ✅ */}
            </button> 

            <input
                value={search}
                onChange={e => setSearch(e.target.value)}
                placeholder="ຄົ້ນຫາ..."
            /* ← ພິມ = filter ໃໝ່ ✅ */
            />

            <input
                type="number"
                value={minPrice}
                onChange={e => setMinPrice(Number(e.target.value))}
                placeholder="ລາຄາຕໍ່າສຸດ..."
            /* ← ປ່ຽນ = filter ໃໝ່ ✅ */
            />

            <p>ພົບ {filtered.length} ລາຍການ</p>
            <ul style={{ overflow: "auto", height: '50vh' }}>
                {filtered.slice(0, filtered.length).map(p => (
                    <li key={p.id}>{p.name} — {p.price.toFixed(0)} ກີບ</li>
                ))}
            </ul>
        </div>
    )
}

export default UseMemoExample1
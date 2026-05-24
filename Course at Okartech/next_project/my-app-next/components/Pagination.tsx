'use client';

import { useRouter, useSearchParams } from 'next/navigation';

type Props = {
    totalPages: number;
};

export default function Pagination({ totalPages }: Props) {
    const router = useRouter();
    const searchParams = useSearchParams();

    const currentPage = Number(searchParams.get('page')) || 1;

    const goToPage = (page: number) => {
        const params = new URLSearchParams(searchParams.toString());
        params.set('page', page.toString());
        router.push(`?${params.toString()}`);
    };

    // 👇 Smart pagination logic
    const generatePages = () => {
        const pages: (number | '...')[] = [];

        if (totalPages <= 7) {
            return Array.from({ length: totalPages }, (_, i) => i + 1);
        }

        pages.push(1);

        if (currentPage > 3) {
            pages.push('...');
        }

        const start = Math.max(2, currentPage - 1);
        const end = Math.min(totalPages - 1, currentPage + 1);

        for (let i = start; i <= end; i++) {
            pages.push(i);
        }

        if (currentPage < totalPages - 2) {
            pages.push('...');
        }

        pages.push(totalPages);

        return pages;
    };

    const pages = generatePages();

    return (
        <div className="flex flex-col sm:flex-row items-center justify-between gap-4 mt-8">

            {/* Info (hidden on small screens) */}
            <div className="hidden sm:block text-sm text-gray-500">
                Page {currentPage} of {totalPages}
            </div>

            {/* Pagination Controls */}
            <div className="flex flex-wrap justify-center gap-2">

                {/* Prev */}
                <button
                    disabled={currentPage === 1}
                    onClick={() => goToPage(currentPage - 1)}
                    className="px-3 py-2 text-sm sm:px-4 sm:py-2 bg-gray-200 rounded-lg disabled:opacity-50 text-black hover:bg-gray-300"
                >
                    Prev
                </button>

                {/* Pages */}
                {pages.map((page, index) =>
                    page === '...' ? (
                        <span
                            key={index}
                            className="px-3 py-2 text-sm text-gray-400"
                        >
                            ...
                        </span>
                    ) : (
                        <button
                            key={page}
                            onClick={() => goToPage(page)}
                            className={`px-3 py-2 text-sm sm:px-4 sm:py-2 rounded-lg transition ${currentPage === page
                                    ? 'bg-blue-500 text-white'
                                    : 'bg-gray-200 text-black hover:bg-gray-300'
                                }`}
                        >
                            {page}
                        </button>
                    )
                )}

                {/* Next */}
                <button
                    disabled={currentPage === totalPages}
                    onClick={() => goToPage(currentPage + 1)}
                    className="px-3 py-2 text-sm sm:px-4 sm:py-2 bg-gray-200 rounded-lg disabled:opacity-50 text-black hover:bg-gray-300"
                >
                    Next
                </button>
            </div>
        </div>
    );
}
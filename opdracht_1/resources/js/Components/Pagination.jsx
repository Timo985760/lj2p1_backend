import React from 'react';
import { Link } from '@inertiajs/react';

export default function Pagination({ pagination, baseUrl }) {
    if (!pagination) {
        return null;
    }

    const { currentPage, totalPages, total, perPage } = pagination;
    const pages = Array.from({ length: totalPages }, (_, i) => i + 1);

    const buildUrl = (page) => {
        const separator = baseUrl.includes('?') ? '&' : '?';
        return `${baseUrl}${separator}page=${page}`;
    };

    return (
        <div
            className="mt-4 flex flex-col items-center justify-between gap-3 rounded-lg border border-gray-200 bg-white px-4 py-3 sm:flex-row dark:border-zinc-800 dark:bg-zinc-900"
            id="pagination-bar"
        >
            <div className="text-xs text-gray-600 dark:text-zinc-400">
                Pagina <span className="font-semibold text-gray-900 dark:text-zinc-100">{currentPage}</span> van{' '}
                <span className="font-semibold text-gray-900 dark:text-zinc-100">{totalPages}</span> &mdash; Totaal{' '}
                <span className="font-semibold text-gray-900 dark:text-zinc-100">{total}</span> records (max. {perPage} per pagina)
            </div>

            <nav className="inline-flex items-center gap-1" aria-label="Pagination">
                {currentPage > 1 ? (
                    <Link
                        href={buildUrl(currentPage - 1)}
                        id="pagination-prev"
                        className="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                    >
                        &laquo; Vorige
                    </Link>
                ) : (
                    <span className="inline-flex cursor-not-allowed items-center rounded-md border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-400 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-600">
                        &laquo; Vorige
                    </span>
                )}

                {pages.map((page) => (
                    <Link
                        key={page}
                        href={buildUrl(page)}
                        id={`pagination-page-${page}`}
                        className={
                            page === currentPage
                                ? 'inline-flex items-center rounded-md border border-blue-600 bg-blue-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm'
                                : 'inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700'
                        }
                    >
                        {page}
                    </Link>
                ))}

                {currentPage < totalPages ? (
                    <Link
                        href={buildUrl(currentPage + 1)}
                        id="pagination-next"
                        className="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                    >
                        Volgende &raquo;
                    </Link>
                ) : (
                    <span className="inline-flex cursor-not-allowed items-center rounded-md border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-400 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-600">
                        Volgende &raquo;
                    </span>
                )}
            </nav>
        </div>
    );
}

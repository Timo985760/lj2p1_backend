import React from 'react';
import { Head, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import Pagination from '@/Components/Pagination';

export default function WijzigenIndex({ auth, leveranciers, pagination }) {
    const content = (
        <div className="py-8">
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                {/* Header volgens Wireframe-02 */}
                <div className="mb-6 flex flex-col items-start justify-between gap-4 border-b border-gray-200 pb-5 sm:flex-row sm:items-center dark:border-zinc-800">
                    <div>
                        <div className="flex items-center gap-2">
                            <span className="rounded bg-indigo-100 px-2.5 py-0.5 text-xs font-semibold text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300">
                                Jamin Manager - Opdracht 3
                            </span>
                        </div>
                        <h1 className="mt-2 text-3xl font-bold tracking-tight text-gray-900 underline decoration-indigo-500 decoration-4 underline-offset-8 dark:text-zinc-100">
                            Overzicht Leveranciers
                        </h1>
                        <p className="mt-2 text-sm text-gray-600 dark:text-zinc-400">
                            Klik op het pen-icoon in de kolom Leverancier Details om de gegevens van een leverancier te bekijken en te wijzigen.
                        </p>
                    </div>
                </div>

                {/* Tabel volgens Wireframe-02 */}
                <div className="overflow-hidden rounded-lg border border-gray-300 bg-white shadow dark:border-zinc-700 dark:bg-zinc-900">
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-gray-300 text-left dark:divide-zinc-700">
                            <thead className="bg-gray-100 dark:bg-zinc-800">
                                <tr>
                                    <th scope="col" className="py-3.5 pl-6 pr-3 text-sm font-bold text-gray-900 dark:text-zinc-100">
                                        Naam
                                    </th>
                                    <th scope="col" className="px-3 py-3.5 text-sm font-bold text-gray-900 dark:text-zinc-100">
                                        Contactpersoon
                                    </th>
                                    <th scope="col" className="px-3 py-3.5 text-sm font-bold text-gray-900 dark:text-zinc-100">
                                        Leveranciernummer
                                    </th>
                                    <th scope="col" className="px-3 py-3.5 text-sm font-bold text-gray-900 dark:text-zinc-100">
                                        Mobiel
                                    </th>
                                    <th scope="col" className="py-3.5 pl-3 pr-6 text-center text-sm font-bold text-gray-900 dark:text-zinc-100">
                                        Leverancier Details
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-gray-200 bg-white dark:divide-zinc-800 dark:bg-zinc-900">
                                {leveranciers && leveranciers.length > 0 ? (
                                    leveranciers.map((lev) => (
                                        <tr
                                            key={lev.id}
                                            className="transition hover:bg-indigo-50/40 dark:hover:bg-zinc-800/60"
                                            id={`wijzigen-leverancier-row-${lev.id}`}
                                        >
                                            <td className="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-semibold text-gray-900 dark:text-zinc-100">
                                                {lev.naam}
                                            </td>
                                            <td className="whitespace-nowrap px-3 py-4 text-sm text-gray-700 dark:text-zinc-300">
                                                {lev.contactpersoon}
                                            </td>
                                            <td className="whitespace-nowrap px-3 py-4 font-mono text-sm text-gray-800 dark:text-zinc-200">
                                                {lev.leveranciernummer}
                                            </td>
                                            <td className="whitespace-nowrap px-3 py-4 text-sm text-gray-700 dark:text-zinc-300">
                                                {lev.mobiel}
                                            </td>
                                            <td className="whitespace-nowrap py-4 pl-3 pr-6 text-center">
                                                <Link
                                                    href={`/wijzigen-leveranciers/${lev.id}`}
                                                    title={`Bekijk en wijzig details van ${lev.naam}`}
                                                    className="inline-flex h-9 w-9 items-center justify-center rounded-md text-indigo-600 transition hover:bg-indigo-50 hover:text-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-indigo-400 dark:hover:bg-indigo-950/40"
                                                    id={`leverancier-details-btn-${lev.id}`}
                                                >
                                                    {/* Pen / Pencil Icon (Wireframe-02) */}
                                                    <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        className="h-5 w-5 stroke-current"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        strokeWidth="2"
                                                    >
                                                        <path
                                                            strokeLinecap="round"
                                                            strokeLinejoin="round"
                                                            d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"
                                                        />
                                                    </svg>
                                                </Link>
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan="5" className="py-8 text-center text-sm text-gray-500 dark:text-zinc-400">
                                            Geen leveranciers gevonden.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Server-side Pagination (max 4 records per pagina) */}
                <Pagination pagination={pagination} baseUrl="/wijzigen-leveranciers" />

                {/* Bottom Right Home Button volgens Wireframe-02 */}
                <div className="mt-6 flex justify-end">
                    <Link
                        href="/dashboard"
                        id="btn-home"
                        className="inline-flex items-center rounded-md border border-gray-300 bg-white px-5 py-2 text-sm font-semibold text-gray-800 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:bg-zinc-700"
                    >
                        home
                    </Link>
                </div>
            </div>
        </div>
    );

    return (
        <>
            <Head title="Overzicht Leveranciers" />
            <AuthenticatedLayout
                header={
                    <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-zinc-100">
                        Overzicht Leveranciers
                    </h2>
                }
            >
                {content}
            </AuthenticatedLayout>
        </>
    );
}

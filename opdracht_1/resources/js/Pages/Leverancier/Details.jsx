import React from 'react';
import { Head, Link } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function Details({ auth, leverancier }) {
    const rows = [
        { label: 'Naam', value: leverancier.naam, id: 'detail-naam' },
        { label: 'Contactpersoon', value: leverancier.contactpersoon, id: 'detail-contactpersoon' },
        { label: 'Leveranciernummer', value: leverancier.leveranciernummer, id: 'detail-leveranciernummer' },
        { label: 'Mobiel', value: leverancier.mobiel, id: 'detail-mobiel' },
        { label: 'Straatnaam', value: leverancier.straat, id: 'detail-straat' },
        { label: 'Huisnummer', value: leverancier.huisnummer, id: 'detail-huisnummer' },
        { label: 'Postcode', value: leverancier.postcode, id: 'detail-postcode' },
        { label: 'Stad', value: leverancier.stad, id: 'detail-stad' },
    ];

    const content = (
        <div className="py-8">
            <div className="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                {/* Header volgens Wireframe-03 */}
                <div className="mb-6 border-b border-gray-200 pb-4 dark:border-zinc-800">
                    <h1 className="text-3xl font-bold tracking-tight text-gray-900 underline decoration-indigo-500 decoration-4 underline-offset-8 dark:text-zinc-100">
                        Leverancier Details
                    </h1>
                </div>

                {/* Verticale 2-koloms tabel volgens Wireframe-03 */}
                <div className="overflow-hidden rounded-lg border border-gray-300 bg-white shadow dark:border-zinc-700 dark:bg-zinc-900">
                    <table className="min-w-full divide-y divide-gray-300 text-left dark:divide-zinc-700">
                        <tbody className="divide-y divide-gray-200 bg-white dark:divide-zinc-800 dark:bg-zinc-900">
                            {rows.map((row) => (
                                <tr key={row.label} className="transition hover:bg-gray-50 dark:hover:bg-zinc-800/50">
                                    <th
                                        scope="row"
                                        className="w-2/5 border-r border-gray-300 bg-gray-50 px-6 py-3.5 text-sm font-bold text-gray-900 dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-zinc-200"
                                    >
                                        {row.label}
                                    </th>
                                    <td
                                        id={row.id}
                                        className="px-6 py-3.5 text-sm font-medium text-gray-900 dark:text-zinc-100"
                                    >
                                        {row.value}
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                {/* Knoppen Wijzig (links) en terug | home (rechts) volgens Wireframe-03 */}
                <div className="mt-6 flex flex-wrap items-center justify-between gap-4">
                    <Link
                        href={`/wijzigen-leveranciers/${leverancier.id}/wijzig`}
                        id="btn-wijzig"
                        className="inline-flex items-center rounded-md border border-gray-800 bg-indigo-600 px-6 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Wijzig
                    </Link>

                    <div className="flex items-center gap-3">
                        <Link
                            href="/wijzigen-leveranciers"
                            id="btn-terug"
                            className="inline-flex items-center rounded-md border border-gray-300 bg-white px-5 py-2 text-sm font-semibold text-gray-800 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:bg-zinc-700"
                        >
                            terug
                        </Link>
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
        </div>
    );

    return (
        <>
            <Head title="Leverancier Details" />
            <AuthenticatedLayout
                header={
                    <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-zinc-100">
                        Leverancier Details
                    </h2>
                }
            >
                {content}
            </AuthenticatedLayout>
        </>
    );
}

import { useEffect, useState } from 'react'
import { getApplications, updateStatus } from '../services/applicationService'
import type { Application, ApplicationStatus, QueueProps } from '../types/application';

export default function Queue({ positionId, filter }: QueueProps) {
    const [applications, setApplications] = useState<Application[] | null>(null)
    const [loadError, setLoadError] = useState('')
    const [saving, setSaving] = useState<Record<number, boolean>>({})
    const [saveError, setSaveError] = useState('')

    useEffect(() => {
        const controller = new AbortController()

        setApplications(null)
        setLoadError('')

        getApplications(positionId, filter, controller.signal)
            .then((data: Application[]) => setApplications(data))
            .catch((error: unknown) => {
                if (!controller.signal.aborted) {
                    const message =
                        error instanceof Error ? error.message : 'Unknown error'

                    setLoadError(`Could not load applications. ${message}`)
                }
            })

        return () => controller.abort()
    }, [positionId, filter])

    // Rows only change to what the server says is saved (no optimistic update).
    const replace = (saved: Application) => {
        setApplications((list) =>
            list?.map((item) => (item.id === saved.id ? saved : item)) ?? null
        )
    }

    async function decide(
        application: Application,
        status: Exclude<ApplicationStatus, 'new'>
    ) {
        setSaving((current) => ({
            ...current,
            [application.id]: true,
        }))

        setSaveError('')

        try {
            const saved = await updateStatus(application.id, status)
            replace(saved)
        } catch (error: unknown) {
            // Handle the latest server-side record (e.g. HTTP 409).
            if (
                error instanceof Error &&
                'current' in error &&
                error.current
            ) {
                replace(error.current as Application)
            }

            const message =
                error instanceof Error ? error.message : 'Unknown error'

            setSaveError(
                `Could not save the decision for ${application.applicant_name}. ${message}`
            )
        } finally {
            setSaving((current) => ({
                ...current,
                [application.id]: false,
            }))
        }
    }

    if (loadError) return <p role="alert">{loadError}</p>

    if (!applications) return <p>Loading…</p>

    const visible = applications.filter(
        (item) => !filter || item.status === filter
    )

    return (
        <>
            {saveError && <p role="alert">{saveError}</p>}

            {visible.length === 0 ? (
                <p>No applications in this queue.</p>
            ) : (
                <table>
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Decision</th>
                        </tr>
                    </thead>

                    <tbody>
                        {visible.map((application) => (
                            <tr key={application.id}>
                                <td>{application.applicant_name}</td>
                                <td>{application.position.title}</td>
                                <td className="status">{application.status}</td>

                                <td>
                                    {application.status === 'new' && (
                                        <>
                                            <button
                                                disabled={!!saving[application.id]}
                                                onClick={() => decide(application, 'shortlisted')}
                                            >
                                                Shortlist
                                            </button>{' '}

                                            <button
                                                disabled={!!saving[application.id]}
                                                onClick={() => decide(application, 'declined')}
                                            >
                                                Decline
                                            </button>
                                        </>
                                    )}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            )}
        </>
    )
}